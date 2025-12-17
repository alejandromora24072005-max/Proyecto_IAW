<?php include("Cabecera.html") ?>
<?php
session_start();
if(!isset($_SESSION["conectado"]) || $_SESSION["conectado"]!=true){
     header("Location:login.php");
} else {
    echo"<form action=comprobacion.php method=post>

<h1>Choose what you want to do in this page:</h1>
<p>In the navigation drop-down menu, choose the queries you want to make.</p>
<p>If you want to perform a bulk data insertion, click on the link.</p>
<a href=data_insert_multiple_wiht_file_csv.php>Upload all the data</a>
<p>Or if you want to make a query that is not on the menu, click on the link below.</p>
<a href=index.php>Other consults</a>
<p>¿¿Are you sure to disconnect??</p>
    <p><input type=submit value=Si name=desconectar>
    <input type=submit value=No name=desconectar></p>
</form>";
}
?>
<?php include("footer.html") ?>