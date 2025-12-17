
<?php
session_start();
?>
<form action="comprobacion.php" method="post">

    <h1>Write your username and password:</h1>
    <p>User<input type="text" name="usuario" required></p>
    <p>Password<input type="password" name="password" required></p>
    <p><input type="submit" value="Identificar">
    <input type="reset" value="Borrar"></p>

</form>
<?php include("footer.html") ?>