<?php
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/WaterQuality.php';
require_admin();
$model = new WaterQuality();
$rows = $model->recent(100);
require_once __DIR__ . '/partials.php';
layout_header('Sensor Data');
?>
<div class="topbar"><h1>Sensor Data Records</h1><a class="btn" href="api/export_csv.php">Export CSV</a></div>
<div class="panel">
<table>
<thead>
<tr><th>Date/Time</th><th>pH</th><th>Turbidity</th><th>Temp</th><th>TDS</th><th>DO</th><th>Status</th><th>Remarks</th></tr>
</thead>
<tbody>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['created_at']) ?></td>
<td><?= htmlspecialchars($r['ph']) ?></td>
<td><?= htmlspecialchars($r['turbidity']) ?></td>
<td><?= htmlspecialchars($r['temperature']) ?></td>
<td><?= htmlspecialchars($r['tds']) ?></td>
<td><?= htmlspecialchars($r['dissolved_oxygen']) ?></td>
<td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
<td><?= htmlspecialchars($r['remarks']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php layout_footer(); ?>
