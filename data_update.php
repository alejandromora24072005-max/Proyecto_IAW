 <?php

session_start();
include("recoge.php");
$actualizar=recoge("actualizar");
$actualizado=recoge("actualizado");
$id=recoge("id");

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} elseif($id=="" || $actualizar=="" || $actualizado==""){
    header("Location:actualizar.php");
}  elseif( ($actualizar=="url" && !filter_var($actualizado, FILTER_VALIDATE_URL))
       || ($actualizar=="domain" && !filter_var($actualizado, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) ){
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

$sql = "UPDATE Apps SET $actualizar='$actualizado' WHERE id=$id";

if (!mysqli_query($conn, $sql)) {
  echo "Error updating record: " . mysqli_error($conn);
}elseif (mysqli_affected_rows($conn)==0){ //Ese id no existe

    echo "Record doesn't exist. Impossible to update it.";} else {
  echo "Record updated successfully";
}

// Close connection
mysqli_close($conn);
}
?>

