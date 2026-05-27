<?php
require_once __DIR__ . '/../core/Database.php';

class WaterQuality {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function thresholds(): array {
        return $this->db->query("SELECT * FROM thresholds ORDER BY id ASC")->fetchAll();
    }

    public function evaluateStatus(array $data): array {
        $thresholds = $this->thresholds();
        $issues = [];
        $unsafeCount = 0;

        foreach ($thresholds as $t) {
            $key = $t['parameter_name'];
            if (!isset($data[$key])) continue;

            $value = (float)$data[$key];
            $min = $t['min_value'] !== null ? (float)$t['min_value'] : null;
            $max = $t['max_value'] !== null ? (float)$t['max_value'] : null;

            if (($min !== null && $value < $min) || ($max !== null && $value > $max)) {
                $unsafeCount++;
                $issues[] = [
                    'parameter_name' => $key,
                    'parameter_value' => $value,
                    'message' => $t['danger_message']
                ];
            }
        }

        if ($unsafeCount >= 2) {
            $status = 'UNSAFE';
        } elseif ($unsafeCount === 1) {
            $status = 'WARNING';
        } else {
            $status = 'SAFE';
        }

        return [
            'status' => $status,
            'issues' => $issues,
            'remarks' => empty($issues) ? 'All parameters normal' : implode(' ', array_column($issues, 'message'))
        ];
    }

    public function insertReading(array $data): int {
        $evaluation = $this->evaluateStatus($data);

        $stmt = $this->db->prepare("
            INSERT INTO sensor_readings 
            (ph, turbidity, temperature, tds, dissolved_oxygen, status, remarks, device_id)
            VALUES (:ph, :turbidity, :temperature, :tds, :dissolved_oxygen, :status, :remarks, :device_id)
        ");

        $stmt->execute([
            ':ph' => $data['ph'],
            ':turbidity' => $data['turbidity'],
            ':temperature' => $data['temperature'],
            ':tds' => $data['tds'],
            ':dissolved_oxygen' => $data['dissolved_oxygen'],
            ':status' => $evaluation['status'],
            ':remarks' => $evaluation['remarks'],
            ':device_id' => $data['device_id'] ?? 'ESP32-WQMS-01'
        ]);

        $readingId = (int)$this->db->lastInsertId();

        foreach ($evaluation['issues'] as $issue) {
            $alert = $this->db->prepare("
                INSERT INTO alerts (reading_id, parameter_name, parameter_value, severity, alert_message)
                VALUES (:reading_id, :parameter_name, :parameter_value, :severity, :alert_message)
            ");
            $alert->execute([
                ':reading_id' => $readingId,
                ':parameter_name' => $issue['parameter_name'],
                ':parameter_value' => $issue['parameter_value'],
                ':severity' => $evaluation['status'],
                ':alert_message' => $issue['message']
            ]);
        }

        return $readingId;
    }

    public function latest(): ?array {
        $stmt = $this->db->query("SELECT * FROM sensor_readings ORDER BY created_at DESC LIMIT 1");
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function recent(int $limit = 50): array {
        $stmt = $this->db->prepare("SELECT * FROM sensor_readings ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function chartData(int $limit = 20): array {
        $stmt = $this->db->prepare("SELECT * FROM sensor_readings ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_reverse($stmt->fetchAll());
    }

    public function alerts(int $limit = 20): array {
        $stmt = $this->db->prepare("SELECT * FROM alerts ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function summary(): array {
        return [
            'total_readings' => (int)$this->db->query("SELECT COUNT(*) FROM sensor_readings")->fetchColumn(),
            'safe' => (int)$this->db->query("SELECT COUNT(*) FROM sensor_readings WHERE status='SAFE'")->fetchColumn(),
            'warning' => (int)$this->db->query("SELECT COUNT(*) FROM sensor_readings WHERE status='WARNING'")->fetchColumn(),
            'unsafe' => (int)$this->db->query("SELECT COUNT(*) FROM sensor_readings WHERE status='UNSAFE'")->fetchColumn(),
            'alerts' => (int)$this->db->query("SELECT COUNT(*) FROM alerts")->fetchColumn()
        ];
    }

    public function updateThreshold(string $name, float $min, float $max): void {
        $stmt = $this->db->prepare("UPDATE thresholds SET min_value=:min, max_value=:max WHERE parameter_name=:name");
        $stmt->execute([':min' => $min, ':max' => $max, ':name' => $name]);
    }
}
