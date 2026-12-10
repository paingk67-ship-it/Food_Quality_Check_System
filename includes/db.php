<?php
/*
 * Database connection, automatic schema setup and business rules.
 * Used by both the web pages and the REST API.
 */
function env_value($key, $default)
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

function config($key = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/config.php';
    }
    return $key === null ? $cfg : (isset($cfg[$key]) ? $cfg[$key] : null);
}

function db()
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    try {
        if (config('db_driver') === 'mysql') {
            $opts[PDO::ATTR_EMULATE_PREPARES] = false;
            $base = 'mysql:host=' . config('db_host') . ';port=' . config('db_port') . ';charset=utf8mb4';
            $name = str_replace('`', '', (string)config('db_name'));
            try {
                $pdo = new PDO($base . ';dbname=' . $name, config('db_user'), config('db_pass'), $opts);
            } catch (PDOException $e) {
                // Database may not exist yet (e.g. fresh local XAMPP): try to create it, then reconnect.
                $server = new PDO($base, config('db_user'), config('db_pass'), $opts);
                $server->exec('CREATE DATABASE IF NOT EXISTS `' . $name . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
                $pdo = new PDO($base . ';dbname=' . $name, config('db_user'), config('db_pass'), $opts);
            }
        } else {
            $path = (string)config('sqlite_path');
            $dir = dirname($path);
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            $pdo = new PDO('sqlite:' . $path, null, null, $opts);
            $pdo->exec('PRAGMA foreign_keys = ON');
        }
    } catch (PDOException $ex) {
        db_fail($ex);
    }
    setup_schema($pdo);
    return $pdo;
}

function db_fail(PDOException $ex)
{
    error_log('Food Quality Check DB error: ' . $ex->getMessage());
    $hint = config('db_driver') === 'mysql'
        ? 'Check that MySQL is running and that DB_HOST / DB_NAME / DB_USER / DB_PASS in includes/config.php are correct.'
        : 'Check that the "storage" folder exists and is writable by the web server, and that the PHP extension pdo_sqlite is enabled.';
    $detail = config('debug') ? $ex->getMessage() : '';
    http_response_code(500);
    if (defined('API_REQUEST')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Database connection failed.'], JSON_PRETTY_PRINT);
    } else {
        echo '<h2>Cannot connect to the database</h2><p>' . htmlspecialchars($hint) . '</p>';
        if ($detail !== '') {
            echo '<pre>' . htmlspecialchars($detail) . '</pre>';
        }
    }
    exit;
}

function setup_schema(PDO $pdo)
{
    $mysql = config('db_driver') === 'mysql';

    if ($mysql) {
        $firstRun = $pdo->query("SHOW TABLES LIKE 'products'")->fetch() === false;
        $pdo->exec("CREATE TABLE IF NOT EXISTS products (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(100) NOT NULL,
            category    VARCHAR(50)  NOT NULL,
            batch_no    VARCHAR(50)  NOT NULL UNIQUE,
            description TEXT,
            created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS inspections (
            id              INT AUTO_INCREMENT PRIMARY KEY,
            product_id      INT NOT NULL,
            inspection_date DATE NOT NULL,
            appearance      TINYINT NOT NULL,
            color           TINYINT NOT NULL,
            smell           TINYINT NOT NULL,
            packaging       TINYINT NOT NULL,
            average         DECIMAL(3,2) NOT NULL,
            result          ENUM('Pass','Fail') NOT NULL,
            note            TEXT,
            created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } else {
        $firstRun = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products'")->fetch() === false;
        $pdo->exec("CREATE TABLE IF NOT EXISTS products (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            name        TEXT NOT NULL,
            category    TEXT NOT NULL,
            batch_no    TEXT NOT NULL UNIQUE,
            description TEXT,
            created_at  TEXT DEFAULT CURRENT_TIMESTAMP
        )");
        $pdo->exec("CREATE TABLE IF NOT EXISTS inspections (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            product_id      INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
            inspection_date TEXT NOT NULL,
            appearance      INTEGER NOT NULL,
            color           INTEGER NOT NULL,
            smell           INTEGER NOT NULL,
            packaging       INTEGER NOT NULL,
            average         REAL NOT NULL,
            result          TEXT NOT NULL,
            note            TEXT,
            created_at      TEXT DEFAULT CURRENT_TIMESTAMP
        )");
    }

    if ($firstRun && config('seed_sample_data')) {
        $products = [
            ['Fresh Milk 1L', 'Dairy', 'BCH-2026-001', 'Pasteurized full-cream milk, 1 litre carton, chilled storage.'],
            ['Wholemeal Bread', 'Bakery', 'BCH-2026-014', 'Sliced wholemeal loaf, 500 g.'],
            ['Orange Juice 500ml', 'Beverage', 'BCH-2026-022', '100% orange juice, 500 ml bottle.'],
            ['Chicken Sausage Pack', 'Meat', 'BCH-2026-031', 'Chicken sausages, pack of 8, refrigerated.'],
            ['Plain Yogurt Cup', 'Dairy', 'BCH-2026-037', 'Plain yogurt, 150 g cup.'],
        ];
        $ins = $pdo->prepare('INSERT INTO products (name, category, batch_no, description) VALUES (?,?,?,?)');
        foreach ($products as $p) {
            $ins->execute($p);
        }
        $insp = [
            [1, '2026-11-14', 4, 4, 3, 5, 'Slight smell variation; packaging intact.'],
            [2, '2026-11-13', 2, 3, 2, 2, 'Dry texture and damaged packaging seal.'],
            [3, '2026-11-12', 5, 4, 5, 4, 'Fresh and well packaged.'],
            [4, '2026-11-11', 3, 3, 3, 3, 'Acceptable, borderline quality.'],
            [5, '2026-11-10', 2, 2, 3, 2, 'Watery texture; lid slightly loose.'],
        ];
        $ins = $pdo->prepare('INSERT INTO inspections
            (product_id, inspection_date, appearance, color, smell, packaging, average, result, note)
            VALUES (?,?,?,?,?,?,?,?,?)');
        foreach ($insp as $i) {
            list($avg, $res) = evaluate($i[2], $i[3], $i[4], $i[5]);
            $ins->execute([$i[0], $i[1], $i[2], $i[3], $i[4], $i[5], $avg, $res, $i[6]]);
        }
    }
}

/* Business rule: average of the four scores; Pass when average >= 3, otherwise Fail. */
function evaluate($appearance, $color, $smell, $packaging)
{
    $avg = round(($appearance + $color + $smell + $packaging) / 4, 2);
    return [$avg, $avg >= config('pass_threshold') ? 'Pass' : 'Fail'];
}

function get_inspection($id)
{
    $st = db()->prepare('SELECT i.*, p.name AS pname, p.batch_no
                         FROM inspections i JOIN products p ON p.id = i.product_id WHERE i.id = ?');
    $st->execute([$id]);
    return $st->fetch();
}

function valid_date($s)
{
    $d = DateTime::createFromFormat('Y-m-d', (string)$s);
    return $d && $d->format('Y-m-d') === $s;
}

function str_len($s)
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}
