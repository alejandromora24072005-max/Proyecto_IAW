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
$sql = "SELECT id, app_name, app_version, date, company_name, url, domain FROM Apps ORDER BY launch_date";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  // Convertir todo a un array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  // Recorrer con foreach
  foreach ($rows as $row) {
    echo "id: " . $row["id"] . " - Name: " . $row["firstname"] . " " . $row["lastname"] . "<br>";
  }

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
}
?>

