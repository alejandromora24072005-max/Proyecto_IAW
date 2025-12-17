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

//Insert data in the table MyGuests
$sql = "INSERT INTO Apps (app_name, app_version, launch_date, company_name, url, domain)
VALUES ('Facebook', '2.1', '2025-12-16', 'Alejandro', 'http://facebook.es', 'facebook.es')";

if (mysqli_query($conn, $sql)==false) {
   echo "Error: " . $sql . "<br>" . mysqli_error($conn);
  
} else {
 $last_id = mysqli_insert_id($conn);
  echo "New record created successfully. <br> Last inserted ID is: " . $last_id;
}

// Close connection
mysqli_close($conn);
}
?> 
