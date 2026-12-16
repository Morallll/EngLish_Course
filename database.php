<?php
$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_NAME") ?: "english_course";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

if (getenv("DB_SSL") === "1") {
    $options[PDO::MYSQL_ATTR_SSL_CA] =
        "/etc/ssl/certs/ca-certificates.crt";

    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        $options
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Không thể kết nối cơ sở dữ liệu.");
}