 <?php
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

// sql to delete table
$sql = "DROP TABLE IF EXISTS Apps";


if (mysqli_query($conn, $sql)==false) {
  echo "Error deleting table: " . mysqli_error($conn);
} else {
  echo "Table Apps (if it existed) deleted successfully";
}

// Close connection
mysqli_close($conn);
?> 
