 <?php

session_start();
include("recoge.php");
$borrar=recoge("borrar");

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} elseif($borrar==""){
    header("Location:borrar.php");
} elseif ($borrar<0 || $borrar>1000){
     header("Location:borrar.php");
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

// sql to delete a record
$sql = "DELETE FROM Apps WHERE id='$borrar'";

if (!mysqli_query($conn, $sql)) {
    echo "Error deleting record: " . mysqli_error($conn);
} elseif (mysqli_affected_rows($conn)==0){ //Ese id no existe

    echo "Record doesn't exist. Impossible to delete it.";}
else{
    echo "Record deleted successfully";
}

// Close connection
mysqli_close($conn);
}
?> 
