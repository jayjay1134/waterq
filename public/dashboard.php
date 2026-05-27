<?php
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/WaterQuality.php';
require_admin();
$model = new WaterQuality();
$latest = $model->latest();
$summary = $model->summary();
$alerts = $model->alerts(5);
require_once __DIR__ . '/partials.php';
layout_header('Dashboard');
?>
<div class="topbar">
    <div>
        <h1>Advanced Water Quality Monitoring Dashboard</h1>
        <p>Real-time IoT monitoring connected to ESP32 and MySQL database.</p>
    </div>
    <div class="status-pill <?= strtolower($latest['status'] ?? 'safe') ?>">
        <?= htmlspecialchars($latest['status'] ?? 'NO DATA') ?>
    </div>
</div>

<section class="cards">
    <div class="metric"><span>pH Level</span><strong id="ph"><?= $latest['ph'] ?? '--' ?></strong><small>Safe: 6.5 - 8.5</small></div>
    <div class="metric"><span>Turbidity</span><strong id="turbidity"><?= $latest['turbidity'] ?? '--' ?></strong><small>NTU, Max: 5</small></div>
    <div class="metric"><span>Temperature</span><strong id="temperature"><?= $latest['temperature'] ?? '--' ?></strong><small>°C, Safe: 20 - 35</small></div>
    <div class="metric"><span>TDS</span><strong id="tds"><?= $latest['tds'] ?? '--' ?></strong><small>ppm, Max: 500</small></div>
    <div class="metric"><span>Dissolved Oxygen</span><strong id="dissolved_oxygen"><?= $latest['dissolved_oxygen'] ?? '--' ?></strong><small>mg/L, Min: 5</small></div>
</section>

<section class="grid-2">
    <div class="panel">
        <h2>Live Sensor Analytics</h2>
        <canvas id="sensorChart" height="120"></canvas>
    </div>
    <div class="panel">
        <h2>System Summary</h2>
        <div class="summary-grid">
            <div><b><?= $summary['total_readings'] ?></b><span>Total Readings</span></div>
            <div><b><?= $summary['safe'] ?></b><span>Safe</span></div>
            <div><b><?= $summary['warning'] ?></b><span>Warning</span></div>
            <div><b><?= $summary['unsafe'] ?></b><span>Unsafe</span></div>
        </div>
        <h3>Recent Alerts</h3>
        <table>
            <thead><tr><th>Parameter</th><th>Value</th><th>Severity</th></tr></thead>
            <tbody>
            <?php foreach ($alerts as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['parameter_name']) ?></td>
                    <td><?= htmlspecialchars($a['parameter_value']) ?></td>
                    <td><span class="badge <?= strtolower($a['severity']) ?>"><?= htmlspecialchars($a['severity']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<script src="assets/js/dashboard.js"></script>
<?php layout_footer(); ?>
