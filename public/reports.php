<?php
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/WaterQuality.php';
require_admin();
$model = new WaterQuality();
$summary = $model->summary();
require_once __DIR__ . '/partials.php';
layout_header('Reports');
?>
<div class="topbar"><h1>Monitoring Reports</h1><button class="btn" onclick="window.print()">Print Report</button></div>
<section class="cards">
    <div class="metric"><span>Total Readings</span><strong><?= $summary['total_readings'] ?></strong></div>
    <div class="metric"><span>Safe Readings</span><strong><?= $summary['safe'] ?></strong></div>
    <div class="metric"><span>Warning Readings</span><strong><?= $summary['warning'] ?></strong></div>
    <div class="metric"><span>Unsafe Readings</span><strong><?= $summary['unsafe'] ?></strong></div>
    <div class="metric"><span>Total Alerts</span><strong><?= $summary['alerts'] ?></strong></div>
</section>
<div class="panel">
<h2>Report Interpretation</h2>
<p>This report summarizes collected water-quality sensor data from the ESP32 IoT device. Values are automatically classified as SAFE, WARNING, or UNSAFE based on configured thresholds.</p>
</div>
<?php layout_footer(); ?>
