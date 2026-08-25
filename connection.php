<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_record1";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit("Database connection failed. Make sure MySQL is running and the database '$dbname' exists.");
}

?>
