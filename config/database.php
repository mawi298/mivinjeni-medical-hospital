<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'mivinjeni_hospital';
$db_port = (int) (getenv('DB_PORT') ?: 3306);

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

if (!$conn) {
    die('<pre>Database connection failed: ' . mysqli_connect_error() . '</pre>');
}

mysqli_set_charset($conn, 'utf8mb4');

function db_query(string $sql)
{
    global $conn;
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        echo '<pre class="debug-sql">MySQL error: ' . mysqli_error($conn) . "\nQuery: " . $sql . '</pre>';
    }
    return $result;
}

function db_one(string $sql): ?array
{
    $result = db_query($sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function db_all(string $sql): array
{
    $rows = [];
    $result = db_query($sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}
