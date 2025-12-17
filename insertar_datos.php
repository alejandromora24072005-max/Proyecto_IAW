<?php include("Cabecera.html") ?>
<?php
session_start();
if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=data_insert_single.php method=post>

    <h1>Complete all fields to insert data:</h1>
    <p>App name<input type=text name=app required></p>
    <p>App version<input type=text name=version required></p>
    <p>Launch date<input type=date name=date required></p>
    <p>Company name<input type=text name=company required></p>
    <p>Url<input type=text name=url required></p>
    <p>Domain<input type=text name=domain required></p>
    <p><input type=submit value=Insertar>
    <input type=reset value=Borrar></p>
    <a href=formulario_consultas.php>Return to form</a>
    <p>¿Are you sure to disconnect?</p>
    <p><input type=submit value=Si name=desconectar>
    <input type=submit value=No name=desconectar></p>

</form>";
}
?>
<?php include("footer.html") ?>