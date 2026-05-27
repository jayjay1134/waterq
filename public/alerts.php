<?php
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/WaterQuality.php';
require_admin();
$model = new WaterQuality();
$alerts = $model->alerts(100);
require_once __DIR__ . '/partials.php';
layout_header('Alerts');
?>
<div class="topbar"><h1>Alert History</h1><p>Automatically generated when values exceed thresholds.</p></div>
<div class="panel">
<table>
<thead><tr><th>Date/Time</th><th>Parameter</th><th>Value</th><th>Severity</th><th>Message</th></tr></thead>
<tbody>
<?php foreach ($alerts as $a): ?>
<tr>
<td><?= htmlspecialchars($a['created_at']) ?></td>
<td><?= htmlspecialchars($a['parameter_name']) ?></td>
<td><?= htmlspecialchars($a['parameter_value']) ?></td>
<td><span class="badge <?= strtolower($a['severity']) ?>"><?= htmlspecialchars($a['severity']) ?></span></td>
<td><?= htmlspecialchars($a['alert_message']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php layout_footer(); ?>
