<?php

session_start();
if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
$servername = "localhost";
$username = "amd";
$password = "amd";
$dbname = "bbdd_amd_mockaroo";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Lanzamos la consulta
$sql = "SELECT COUNT(*) AS total_records FROM Apps";

$result = mysqli_query($conn, $sql);
if ($result==false) {
    echo "Error in the query: " . mysqli_error($conn);
}
else {

// Obtener la única fila de resultados
$row = mysqli_fetch_assoc($result);

// Acceder al valor contado
$records_count = $row["total_records"];

echo "The table consists of **" . $records_count . "** records.";

}

// Close connection
mysqli_close($conn);
}
?>

