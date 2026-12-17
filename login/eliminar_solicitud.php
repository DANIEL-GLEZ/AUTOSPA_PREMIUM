<?php
require "seguridad.php";
require "conexion.php";

$id = $_GET['id'];

$eliminar = "DELETE FROM solicitudes WHERE id = '$id'";
$resultado = mysqli_query($conectar, $eliminar);

if ($resultado) {
  echo '
    <script>
      alert("Solicitud eliminada correctamente");
      location.href = "ver_solicitudes.php";
    </script>
  ';
} else {
  echo '
    <script>
      alert("Error al eliminar la solicitud");
      location.href = "ver_solicitudes.php";
    </script>
  ';
}
?>