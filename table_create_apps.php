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

// sql to create table
$sql = "CREATE TABLE Apps (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
app_name VARCHAR(30) NOT NULL,
app_version VARCHAR(30) NOT NULL,
launch_date DATE,
company_name VARCHAR(50),
url VARCHAR(200),
domain VARCHAR(200),
reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)==false) {
  echo "Error creating table: " . mysqli_error($conn);
} else {
  echo "Table MyGuests created successfully";
}

// Close connection
mysqli_close($conn);
?> 
