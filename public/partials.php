<?php
function layout_header(string $title): void {
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">WQMS</div>
        <a href="dashboard.php">Dashboard</a>
        <a href="sensor-data.php">Sensor Data</a>
        <a href="alerts.php">Alerts</a>
        <a href="reports.php">Reports</a>
        <a href="thresholds.php">Thresholds</a>
        <a href="logout.php" class="logout">Logout</a>
    </aside>
    <main class="content">
<?php
}
function layout_footer(): void {
?>
    </main>
</div>
</body>
</html>
<?php } ?>
