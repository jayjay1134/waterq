<?php
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/models/WaterQuality.php';
$model = new WaterQuality();
json_response(['success' => true, 'data' => $model->chartData(30)]);
