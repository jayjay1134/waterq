<?php
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/models/WaterQuality.php';

$config = require __DIR__ . '/../../app/config/database.php';
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    $data = $_POST;
}

if (($data['api_key'] ?? '') !== $config['api_key']) {
    json_response(['success' => false, 'message' => 'Invalid API key'], 401);
}

$required = ['ph', 'turbidity', 'temperature', 'tds', 'dissolved_oxygen'];
foreach ($required as $field) {
    if (!isset($data[$field]) || !is_numeric($data[$field])) {
        json_response(['success' => false, 'message' => "Missing or invalid field: $field"], 422);
    }
}

$model = new WaterQuality();
$id = $model->insertReading([
    'ph' => (float)$data['ph'],
    'turbidity' => (float)$data['turbidity'],
    'temperature' => (float)$data['temperature'],
    'tds' => (float)$data['tds'],
    'dissolved_oxygen' => (float)$data['dissolved_oxygen'],
    'device_id' => $data['device_id'] ?? 'ESP32-WQMS-01'
]);

json_response(['success' => true, 'message' => 'Reading saved', 'reading_id' => $id]);
