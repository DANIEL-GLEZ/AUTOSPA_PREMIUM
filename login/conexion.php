<?php
$host = "localhost";
$user = "root";
$pass = "";
$bd = "lavadero";

$conectar = mysqli_connect($host, $user, $pass, $bd);

if (!$conectar) {
  echo "Error al conectar a la base de datos";
}
?>