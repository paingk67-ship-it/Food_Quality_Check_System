<?php
// Documentation page for the open-data REST API
require_once __DIR__ . '/includes/web.php';
$title = 'Open Data API'; $active = 'api';
require __DIR__ . '/includes/header.php';
?>
<h1>Open Data REST API</h1>
<p class="muted">Read-only, no login needed, JSON responses. Pretty URLs (<code>/api/products</code>) work when URL rewriting is
enabled (Apache .htaccess or router.php); the <code>.php</code> form below always works.</p>

<div class="card">
  <h3 style="margin-top:0"><span class="badge Pass">GET</span> api/products.php</h3>
  <p>Food product catalogue with total inspections and the latest result for each product.</p>
  <table>
    <tr><th>Parameter</th><th>Description</th></tr>
    <tr><td><code>q</code></td><td>Search in product name, category or batch number</td></tr>
    <tr><td><code>category</code></td><td>Filter by category, e.g. Dairy</td></tr>
  </table>
  <p class="actions" style="margin-top:12px">
    <a class="btn sm outline" target="_blank" href="api/products.php">Try: all products</a>
    <a class="btn sm outline" target="_blank" href="api/products.php?category=Dairy">Try: category=Dairy</a>
  </p>
</div>

<div class="card">
  <h3 style="margin-top:0"><span class="badge Pass">GET</span> api/inspections.php</h3>
  <p>Quality inspection records (scores, average, Pass/Fail) with summary counts for the returned records.</p>
  <table>
    <tr><th>Parameter</th><th>Description</th></tr>
    <tr><td><code>result</code></td><td><code>Pass</code> or <code>Fail</code></td></tr>
    <tr><td><code>from</code>, <code>to</code></td><td>Date range, format <code>YYYY-MM-DD</code></td></tr>
    <tr><td><code>product_id</code></td><td>Only inspections of one product</td></tr>
  </table>
  <p class="actions" style="margin-top:12px">
    <a class="btn sm outline" target="_blank" href="api/inspections.php">Try: all inspections</a>
    <a class="btn sm outline" target="_blank" href="api/inspections.php?result=Fail">Try: result=Fail</a>
  </p>
</div>

<div class="card">
  <h3 style="margin-top:0">Example response &ndash; /api/inspections</h3>
<pre>{
  "success": true,
  "filters": { "result": null, "from": null, "to": null, "product_id": null },
  "summary": { "total": 5, "passed": 3, "failed": 2, "pass_rate": 60 },
  "count": 5,
  "data": [
    {
      "id": 1,
      "inspection_date": "2026-11-14",
      "product": { "id": 1, "name": "Fresh Milk 1L", "category": "Dairy", "batch_no": "BCH-2026-001" },
      "scores": { "appearance": 4, "color": 4, "smell": 3, "packaging": 5 },
      "average": 4,
      "result": "Pass",
      "note": "Slight smell variation; packaging intact."
    }
  ]
}</pre>
  <p class="muted">Invalid parameters return HTTP 422 with <code>{"success": false, "message": ..., "errors": {...}}</code>.
  Other methods than GET return HTTP 405. CORS is open (<code>Access-Control-Allow-Origin: *</code>).</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
