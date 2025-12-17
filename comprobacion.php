<?php include("Cabecera.html") ?>
<?php
session_start();
include("recoge.php");
$usuario=recoge("usuario");
$password=recoge("password");
$desconectar=recoge("desconectar");
$sql=recoge("sql");
$_SESSION["conectado"]=false;
if($usuario=="" || $password==""){
    $_SESSION["conectado"]=false;
    header("Location:login.php");
} elseif($usuario!="admin" || $password!="P4ssw0rd"){
    $_SESSION["conectado"]=false;
    header("Location:login.php");
} else {
    $_SESSION["conectado"]=true;
    header("Location:formulario_consultas.php");
}
if($desconectar=="Si"){
    session_destroy();
} elseif($desconectar=="No"){
     $_SESSION["conectado"]=true;
    header("Location:formulario_consultas.php");
}

if($sql=="insertar"){
     $_SESSION["conectado"]=true;
    header("Location:insertar_datos.php");
} elseif($sql=="filtrar"){
     $_SESSION["conectado"]=true;
    header("Location:filtrar.php");
} elseif($sql=="ordenar"){
     $_SESSION["conectado"]=true;
    header("Location:ordenar.php");
} elseif($sql=="borrar"){
     $_SESSION["conectado"]=true;
    header("Location:borrar.php");
} elseif($sql=="actualizar"){
     $_SESSION["conectado"]=true;
    header("Location:actualizar.php");
}
?>
<?php include("footer.html") ?>