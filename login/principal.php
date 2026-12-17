<?php
require "seguridad.php";
require "conexion.php";

$res_sol = mysqli_query($conectar, "SELECT COUNT(*) AS total FROM solicitudes");
$fila_sol = mysqli_fetch_assoc($res_sol);
$total_solicitudes = $fila_sol['total'];

$res_usr = mysqli_query($conectar, "SELECT COUNT(*) AS total FROM usuarios");
$fila_usr = mysqli_fetch_assoc($res_usr);
$total_usuarios = $fila_usr['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <?php include("cabecera.php"); ?>

<div class="contenido_admin">
    <div class="banner_bienvenida">
      <div>
        <h2>Bienvenido de nuevo, <?php echo $_SESSION['usuario']; ?> 👋</h2>
        <p>Panel de control administrativo de AutoSpa Premium.</p>
      </div>
      <span class="badge_estado">● Sistema en línea</span>
    </div>

    <div class="dashboard_grid">
      <div class="kpi_card borde_azul">
        <div class="kpi_icono">🚗</div>
        <h3>Total de Solicitudes</h3>
        <p class="kpi_numero"><?php echo $total_solicitudes; ?></p>
        <a href="ver_solicitudes.php" class="kpi_link">Ver listado completo →</a>
      </div>

      <div class="kpi_card borde_verde">
        <div class="kpi_icono">🔐</div>
        <h3>Administradores</h3>
        <p class="kpi_numero"><?php echo $total_usuarios; ?></p>
        <span class="kpi_sub">Seguridad con hash bcrypt</span>
      </div>

      <div class="kpi_card borde_oscuro">
        <div class="kpi_icono">⚡</div>
        <h3>Acción Rápida</h3>
        <p class="kpi_texto">Registra una nueva cita de lavado ahora mismo.</p>
        <a href="agregar_solicitud.php" class="btn_azul_admin">+ Nueva Solicitud</a>
      </div>
    </div>
  </div>

</body>
</html>