<?php
require_once __DIR__ . '/../../app/models/WaterQuality.php';
$model = new WaterQuality();
$rows = $model->recent(1000);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="water_quality_readings.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Date Time', 'pH', 'Turbidity', 'Temperature', 'TDS', 'Dissolved Oxygen', 'Status', 'Remarks']);
foreach ($rows as $r) {
    fputcsv($out, [$r['created_at'], $r['ph'], $r['turbidity'], $r['temperature'], $r['tds'], $r['dissolved_oxygen'], $r['status'], $r['remarks']]);
}
fclose($out);
exit;
