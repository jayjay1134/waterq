# Advanced Water Quality Monitoring System

Expert web-based IoT dashboard for ESP32 water-quality monitoring.

## Stack
- PHP 8+
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- Chart.js
- XAMPP compatible
- ESP32 Arduino code included

## Features
- Professional admin dashboard
- Live sensor cards
- Real-time chart updates
- REST-style PHP API
- MySQL database logging
- Automatic alert generation
- Threshold management
- Sensor history table
- CSV export
- Reports summary
- ESP32 HTTP POST integration
- API key protection for device upload

## Setup in XAMPP

1. Copy the folder `water_quality_iot_expert` into:
   `C:\xampp\htdocs\`

2. Open XAMPP and start:
   - Apache
   - MySQL

3. Open phpMyAdmin:
   `http://localhost/phpmyadmin`

4. Import:
   `database/water_quality_iot.sql`

5. Edit database settings if needed:
   `app/config/database.php`

6. Open the system:
   `http://localhost/water_quality_iot_expert/public/`

## Default Admin Login
Username: `admin`  
Password: `admin123`

Note: This uses simple admin login only, not secure authentication, based on prototype requirement.

## ESP32 Upload Endpoint

URL:
`http://YOUR_PC_IP/water_quality_iot_expert/public/api/ingest.php`

API Key:
`WQMS-ESP32-2026`

Example:
```json
{
  "api_key": "WQMS-ESP32-2026",
  "ph": 7.2,
  "turbidity": 2.3,
  "temperature": 28.5,
  "tds": 180,
  "dissolved_oxygen": 6.8
}
```
