<?php
/*
 * Food Quality Check System - configuration
 * Every value can be set here OR through an environment variable (Docker / hosting panels).
 *
 *  DB_DRIVER   mysql (default, XAMPP, cPanel, VPS)  |  sqlite (zero setup)
 */
return [
    'app_name'         => 'Food Quality Check',
    'debug'            => filter_var(env_value('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),

    'db_driver'        => env_value('DB_DRIVER', 'mysql'),

    // --- SQLite settings (used when DB_DRIVER=sqlite) ---
    'sqlite_path'      => env_value('SQLITE_PATH', dirname(__DIR__) . '/storage/food_quality.sqlite'),

    // --- MySQL settings (used when DB_DRIVER=mysql) ---
    'db_host'          => env_value('DB_HOST', 'localhost'),
    'db_port'          => env_value('DB_PORT', '3307'),
    'db_name'          => env_value('DB_NAME', 'food_quality_db'),
    'db_user'          => env_value('DB_USER', 'root'),
    'db_pass'          => env_value('DB_PASS', ''),

    // Insert 5 demo products + 5 demo inspections on the very first run.
    // Set to false for a real production system that should start empty.
    'seed_sample_data' => filter_var(env_value('SEED_SAMPLE_DATA', 'true'), FILTER_VALIDATE_BOOLEAN),

    // Business rule: Pass when the average score is at least this value.
    'pass_threshold'   => 3,
];
