<?php
require "conexion.php";

$usuario = trim($_POST['usuario']);
$contrasena = $_POST['contrasena'];

$stmt = mysqli_prepare($conectar, "SELECT usuario, contrasena FROM usuarios WHERE usuario = ?");
mysqli_stmt_bind_param($stmt, "s", $usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if ($fila = mysqli_fetch_assoc($resultado)) {
  if (password_verify($contrasena, $fila['contrasena'])) {
    session_start();
    $_SESSION['autentificado'] = "SI";
    $_SESSION['usuario'] = $fila['usuario'];
    header("Location: principal.php");
    exit();
  }
}

echo '
  <script>
    alert("Usuario o contraseña incorrectos");
    location.href = "index.php";
  </script>
';

mysqli_stmt_close($stmt);
mysqli_close($conectar);
?>