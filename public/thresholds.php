<?php
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/WaterQuality.php';
require_admin();
$model = new WaterQuality();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['thresholds'] as $name => $values) {
        $model->updateThreshold($name, (float)$values['min'], (float)$values['max']);
    }
    header('Location: thresholds.php?saved=1');
    exit;
}

$thresholds = $model->thresholds();
require_once __DIR__ . '/partials.php';
layout_header('Thresholds');
?>
<div class="topbar"><h1>Threshold Management</h1><p>Update safe ranges for automatic alert detection.</p></div>
<?php if (isset($_GET['saved'])): ?><div class="alert success">Thresholds updated successfully.</div><?php endif; ?>
<div class="panel">
<form method="POST">
<table>
<thead><tr><th>Parameter</th><th>Unit</th><th>Minimum</th><th>Maximum</th><th>Message</th></tr></thead>
<tbody>
<?php foreach ($thresholds as $t): ?>
<tr>
<td><?= htmlspecialchars($t['parameter_name']) ?></td>
<td><?= htmlspecialchars($t['unit']) ?></td>
<td><input type="number" step="0.01" name="thresholds[<?= htmlspecialchars($t['parameter_name']) ?>][min]" value="<?= htmlspecialchars($t['min_value']) ?>"></td>
<td><input type="number" step="0.01" name="thresholds[<?= htmlspecialchars($t['parameter_name']) ?>][max]" value="<?= htmlspecialchars($t['max_value']) ?>"></td>
<td><?= htmlspecialchars($t['danger_message']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<button class="btn" type="submit">Save Thresholds</button>
</form>
</div>
<?php layout_footer(); ?>
