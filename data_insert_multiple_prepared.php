<?php

session_start();
if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
$servername = "localhost";
$username = "amd";
$password = "amd";
$dbname = "bbdd_amd_mockaroo";

// Create connection (procedural)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";
// Prepare statement
$stmt = mysqli_prepare($conn, "INSERT INTO Apps (app_name, app_version, launch_date, company_name, url, domain) VALUES (?, ?, ?, ?, ?, ?)");

// Bind parameters
mysqli_stmt_bind_param($stmt, "ssssss", $app, $version, $date, $company, $url, $domain);

// Set parameters and execute first record
$app = "Facebook";
$version = "2.1";
$date = "2025-12-16";
$company='Alejandro';
$url='http://facebook.es';
$domain='facebook.es';
mysqli_stmt_execute($stmt);

// Second record
$app = "Instagram";
$version = "2.2";
$date = "2025-12-17";
$company='Pablo';
$url='http://instagram.es';
$domain='instagram.es';
mysqli_stmt_execute($stmt);

// Third record
$app = "Youtube";
$version = "2.3";
$date = "2025-12-18";
$company='Manuel';
$url='http://youtube.es';
$domain='youtube.es';
mysqli_stmt_execute($stmt);

echo "New records created successfully";

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
}
?>

