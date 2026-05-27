CREATE DATABASE IF NOT EXISTS water_quality_iot CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE water_quality_iot;

DROP TABLE IF EXISTS alerts;
DROP TABLE IF EXISTS sensor_readings;
DROP TABLE IF EXISTS thresholds;
DROP TABLE IF EXISTS admin_settings;

CREATE TABLE admin_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password_plain VARCHAR(100) NOT NULL,
    system_name VARCHAR(150) NOT NULL DEFAULT 'Advanced Water Quality Monitoring System',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin_settings (username, password_plain, system_name)
VALUES ('admin', 'admin123', 'Advanced Water Quality Monitoring System');

CREATE TABLE thresholds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parameter_name VARCHAR(100) NOT NULL UNIQUE,
    unit VARCHAR(30),
    min_value FLOAT NULL,
    max_value FLOAT NULL,
    danger_message VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO thresholds (parameter_name, unit, min_value, max_value, danger_message) VALUES
('ph', 'pH', 6.5, 8.5, 'pH level is outside the safe range.'),
('turbidity', 'NTU', 0, 5, 'Turbidity level is too high.'),
('temperature', '°C', 20, 35, 'Water temperature is outside the safe range.'),
('tds', 'ppm', 0, 500, 'TDS level is too high.'),
('dissolved_oxygen', 'mg/L', 5, 14, 'Dissolved oxygen level is unsafe.');

CREATE TABLE sensor_readings (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ph FLOAT NOT NULL,
    turbidity FLOAT NOT NULL,
    temperature FLOAT NOT NULL,
    tds FLOAT NOT NULL,
    dissolved_oxygen FLOAT NOT NULL,
    status ENUM('SAFE','WARNING','UNSAFE') NOT NULL DEFAULT 'SAFE',
    remarks VARCHAR(255),
    device_id VARCHAR(100) DEFAULT 'ESP32-WQMS-01',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
);

CREATE TABLE alerts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    reading_id BIGINT NULL,
    parameter_name VARCHAR(100) NOT NULL,
    parameter_value FLOAT NOT NULL,
    severity ENUM('WARNING','UNSAFE') NOT NULL DEFAULT 'WARNING',
    alert_message VARCHAR(255) NOT NULL,
    is_resolved TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reading_id) REFERENCES sensor_readings(id) ON DELETE SET NULL,
    INDEX idx_alert_created (created_at),
    INDEX idx_alert_severity (severity)
);

INSERT INTO sensor_readings (ph, turbidity, temperature, tds, dissolved_oxygen, status, remarks, device_id, created_at) VALUES
(7.1, 2.1, 28.2, 180, 7.0, 'SAFE', 'All parameters normal', 'ESP32-WQMS-01', NOW() - INTERVAL 6 HOUR),
(7.4, 3.2, 28.7, 210, 6.7, 'SAFE', 'All parameters normal', 'ESP32-WQMS-01', NOW() - INTERVAL 5 HOUR),
(6.2, 4.1, 29.1, 230, 6.2, 'WARNING', 'pH level needs attention', 'ESP32-WQMS-01', NOW() - INTERVAL 4 HOUR),
(7.0, 6.6, 30.2, 260, 5.8, 'WARNING', 'Turbidity level needs attention', 'ESP32-WQMS-01', NOW() - INTERVAL 3 HOUR),
(8.9, 7.4, 36.5, 620, 4.4, 'UNSAFE', 'Multiple unsafe parameters detected', 'ESP32-WQMS-01', NOW() - INTERVAL 2 HOUR),
(7.3, 2.8, 28.9, 190, 6.9, 'SAFE', 'All parameters normal', 'ESP32-WQMS-01', NOW() - INTERVAL 1 HOUR);
