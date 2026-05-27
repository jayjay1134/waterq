<?php
function json_response($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function require_admin(): void {
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: index.php');
        exit;
    }
}

function app_url(string $path = ''): string {
    return $path;
}
