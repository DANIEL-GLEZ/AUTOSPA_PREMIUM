<?php
require "seguridad.php";
require "conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['estado'])) {
  $id = intval($_POST['id']);
  $estado = $_POST['estado'];

  $permitidos = ['Pendiente', 'En Proceso', 'Listo'];
  if (in_array($estado, $permitidos)) {
    $stmt = mysqli_prepare($conectar, "UPDATE solicitudes SET estado = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $estado, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
}

mysqli_close($conectar);
header("Location: ver_solicitudes.php");
exit();
?>