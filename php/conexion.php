<?php
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect('127.0.0.1', 'root', '4591096767', 'sistema_duncan', 3307);

if (!$conn) {
    $conn = @mysqli_connect('127.0.0.1', 'root', '', 'sistema_duncan', 3307);
}

if (!$conn) {
    $conn = @mysqli_connect('localhost', 'root', '4591096767', 'sistema_duncan', 3306);
}

if (!$conn) {
    die(json_encode(['error' => 'Error de conexión: ' . mysqli_connect_error()]));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
