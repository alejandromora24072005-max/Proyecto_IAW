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

// Nombre del archivo CSV en la misma carpeta
$archivo = "MOCK_DATA.csv";

// Abrir archivo
if (($gestor = fopen($archivo, "r")) !== FALSE) {
    $fila = 0;
    while (($datos = fgetcsv($gestor, 10000, ",")) !== FALSE) {
        // Saltar encabezado
        if ($fila == 0) {
            $fila++;
            continue;
        }

        // Mapear columnas (6 campos)
        $app = mysqli_real_escape_string($conn, $datos[0]);
        $version = mysqli_real_escape_string($conn, $datos[1]);
        $date = mysqli_real_escape_string($conn, $datos[2]);
        $company = mysqli_real_escape_string($conn, $datos[3]);
        $url  = mysqli_real_escape_string($conn, $datos[4]);
        $domain  = mysqli_real_escape_string($conn, $datos[5]);

        $sql = "INSERT INTO Apps (app_name, app_version, launch_date, company_name, url, domain)
                VALUES ('$app', '$version', '$date', '$company', '$url', '$domain')";

        if (!mysqli_query($conn, $sql)) {
            echo "Error en fila $fila: " . mysqli_error($conn) . "<br>";
        }
        if (count($datos) < 6) {
    echo "Fila $fila incompleta: " . implode(",", $datos) . "<br>";
    $fila++;
    continue;
}

        $fila++;
    }
    fclose($gestor);
    echo "Carga masiva completada con éxito.";
} else {
    echo "No se pudo abrir el archivo CSV.";
}

// Close connection
mysqli_close($conn);
}
?> 