<?php include("Cabecera.html") ?>
<?php
session_start();


if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=data_select_where.php method=get>

    <h1>Select a field to filter:</h1>
    <input type=radio name=filtrar value=app_name>App_name
    <input type=radio name=filtrar value=app_version>App_version
    <input type=radio name=filtrar value=launch_date>Launch_date
    <input type=radio name=filtrar value=company_name>Company_name
    <input type=radio name=filtrar value=url>Url
    <input type=radio name=filtrar value=domain>Domain
    <p><input type=text name=filtrado required></p>
    <p><input type=submit value=Enviar></p>
     <p>¿Are you sure to disconnect?</p>
    <p><input type=submit value=Si name=desconectar>
    <input type=submit value=No name=desconectar></p>

</form>
<a href=formulario_consultas.php>Return to form</a>";
}
?>
<?php include("footer.html") ?>