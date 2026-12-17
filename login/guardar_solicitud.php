<?php
require "seguridad.php";
require "conexion.php";

$nombre_cliente = $_POST['nombre_cliente'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$color = $_POST['color'];
$placas = $_POST['placas'];
$tamano = $_POST['tamano'];
$dia = $_POST['dia'];
$horario = $_POST['horario'];
$transferencia = $_POST['transferencia'];

$ruta_temporal = $_FILES['recibo']['tmp_name'];
$nombre_imagen = $_FILES['recibo']['name'];
$tipo_imagen = $_FILES['recibo']['type'];
$peso_imagen = $_FILES['recibo']['size'];

if ($peso_imagen > 1000000) {
  echo '
    <script>
      alert("El recibo es demasiado pesado (maximo 1 MB)");
      window.history.go(-1);
    </script>
  ';
  exit();
}

$ruta_archivos = 'recibos';

date_default_timezone_set('America/Merida');
$fechahora = date('YmdHis');
$sufijo = bin2hex(random_bytes(8));

$nombre_unico = $fechahora . "-" . $sufijo . "-" . $nombre_imagen;
$ruta_final = $ruta_archivos . "/" . $nombre_unico;

if ($tipo_imagen == "image/jpeg" || $tipo_imagen == "image/png" || $tipo_imagen == "image/gif" || $tipo_imagen == "image/jpg" || $tipo_imagen == "image/webp") {
  move_uploaded_file($ruta_temporal, $ruta_final);
} else {
  echo '
    <script>
      alert("El archivo que subiste NO es una imagen valida");
      window.history.go(-1);
    </script>
  ';
  exit();
}

$insertar = "INSERT INTO solicitudes (nombre_cliente, marca, modelo, color, placas, tamano, dia, horario, transferencia, recibo)
             VALUES ('$nombre_cliente', '$marca', '$modelo', '$color', '$placas', '$tamano', '$dia', '$horario', '$transferencia', '$ruta_final')";

$resultado = mysqli_query($conectar, $insertar);

if ($resultado) {
  echo '
    <script>
      alert("Solicitud guardada correctamente");
      location.href = "ver_solicitudes.php";
    </script>
  ';
} else {
  echo '
    <script>
      alert("Error al guardar la solicitud");
      window.history.go(-1);
    </script>
  ';
}
?>