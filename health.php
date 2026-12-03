<?php
header("Content-Type: application/json");

$host = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") !== false ? getenv("DB_PASS") : "";
$database = getenv("DB_NAME") ?: "student_notes_db";
$port = (int)(getenv("DB_PORT") ?: 3306);

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    http_response_code(503);
    echo json_encode([
        "status" => "unhealthy",
        "service" => "student-notes-portal",
        "database" => "disconnected"
    ]);
    exit();
}

$ping = @mysqli_query($conn, "SELECT 1");
mysqli_close($conn);

if (!$ping) {
    http_response_code(503);
    echo json_encode([
        "status" => "unhealthy",
        "service" => "student-notes-portal",
        "database" => "unreachable"
    ]);
    exit();
}

http_response_code(200);
echo json_encode([
    "status" => "healthy",
    "service" => "student-notes-portal",
    "database" => "connected"
]);
