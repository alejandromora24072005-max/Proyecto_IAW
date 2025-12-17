<?php include("Cabecera.html") ?>
<?php
session_start();
if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=data_select_where_orderby_html_table.php method=post>
<h1>Choose how to order the registers:</h1>
<input type=radio name=orden value=ASC>Ascending
<input type=radio name=orden value=DESC>Descending
<p><input type=submit value=Enviar></p>
<a href=formulario_consultas.php>Retunr to the form</a>
<p>¿Are you sure to disconnect?</p>
    <p><input type=submit value=Si name=desconectar>
    <input type=submit value=No name=desconectar></p>
    </form>";
}
?>

<?php include("footer.html") ?>