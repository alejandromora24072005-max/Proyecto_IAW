<?php

session_start();
include("recoge.php");
$filtrar=recoge("filtrar");
$filtrado=recoge("filtrado");

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} elseif($filtrar=="" || $filtrado==""){
    header("Location:filtrar.php");
} elseif( ($filtrar=="url" && !filter_var($filtrado, FILTER_VALIDATE_URL))
       || ($filtrar=="domain" && !filter_var($filtrado, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) ){
    header("Location:actualizar.php");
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
$sql = "SELECT id, app_name, app_version, launch_date, company_name, url, domain FROM Apps WHERE $filtrar='$filtrado'";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  // Convertir el resultado a un array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  // Recorrer con foreach
  foreach ($rows as $row) {
    echo "id: " . $row["id"] . " - Name: " . $row["app_name"] . " <br>" . $row["app_version"] . " <br>" . $row["launch_date"] . "<br>
    " . $row["company_name"] . " <br>" . $row["url"] . "<br>" . $row["domain"] . "<br>";
  }

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
}
?>

