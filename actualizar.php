<?php include("Cabecera.html") ?>
<?php
session_start();

if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=data_update.php method=post>

    <h1>Select a field and enter ID to change it:</h1>
    <input type=radio name=actualizar value=app_name>App_name
    <input type=radio name=actualizar value=app_version>App_version
    <input type=radio name=actualizar value=launch_date>Launch_date
    <input type=radio name=actualizar value=company_name>Company_name
    <input type=radio name=actualizar value=url>Url
    <input type=radio name=actualizar value=domain>Domain
    <p><input type=text name=actualizado></p>
    <p>ID que se actualiza es<input type=number name=id required></p>
    <p><input type=submit value=Enviar></p>

</form>
<a href=formulario_consultas.php>Return to the form</a>";
}
?>
<?php include("footer.html") ?>