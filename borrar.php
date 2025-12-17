<?php include("Cabecera.html") ?>
<?php
session_start();


if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=data_delete.php method=post>

    <h1>Insert code user to delete the register:</h1>
    <p>ID de usuario<input type=number name=borrar required min=1 max=999></p>
    <p><input type=submit value=Enviar></p>
    <a href=formulario_consultas.php>Return to the form</a>
    <p>¿Are you sure to disconnect?</p>
    <p><input type=submit value=Si name=desconectar>
    <input type=submit value=No name=desconectar></p>
</form>";
}
?>
<?php include("footer.html") ?>