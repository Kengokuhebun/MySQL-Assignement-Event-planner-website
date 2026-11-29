<?php
session_start();

$host = "mysql-uks-uos-csm-prd-mysql01-01.mysql.database.azure.com";
$user = "sab00571";
$pass = "your_azure_password";
$dbname = "sab00571";

// Connect to Azure MySQL (uses SSL as required by Azure)
$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);
mysqli_real_connect($conn, $host, $user, $pass, $dbname, 3306, NULL, MYSQLI_CLIENT_SSL);

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
