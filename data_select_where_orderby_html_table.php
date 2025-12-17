<?php

session_start();
include("recoge.php");
$orden=recoge("orden");

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} elseif($orden==""){
    header("Location:ordenar.php");
}else {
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
$sql = "SELECT id, app_name, app_version, launch_date, company_name, url, domain FROM Apps ORDER BY launch_date $orden";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  // Convert result to an array so foreach can be used
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  

  foreach ($rows as $row) {
    echo "id: " . $row["id"] . " <br>- Name: " . $row["app_name"] . "<br> 
    " . $row["app_version"] . "<br>
    " . $row["launch_date"] . "<br>
    " . $row["company_name"] . "<br>";
  }



} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
}
?>

