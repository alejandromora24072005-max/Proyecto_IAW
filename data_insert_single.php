 <?php

session_start();
include("recoge.php");
$app=recoge("app");
$version=recoge("version");
$date=recoge("date");
$company=recoge("company");
$url=recoge("url");
$domain=recoge("domain");

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} elseif($app=="" || $version=="" || $date=="" || $company=="" || $url=="" || $domain==""){
    header("Location:insertar_datos.php");
} elseif ( filter_var($url, FILTER_VALIDATE_URL)!=true
        || filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)!=true){
     header("Location:insertar_datos.php");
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
VALUES ('$app', '$version', '$date', '$company', '$url', '$domain')";

if (!mysqli_query($conn, $sql)) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
else {
    echo "New record created successfully";
}

// Close connection
mysqli_close($conn);
}
?>

