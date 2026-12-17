<?php require "seguridad.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Solicitud - AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <?php include("cabecera.php"); ?>

  <div class="contenido_admin">
    <h3 class="titulo_admin">Registrar Solicitud de Lavado</h3>


    <form action="guardar_solicitud.php" method="post" enctype="multipart/form-data" class="form_admin">
      
      <label>Nombre del cliente:</label>
      <input type="text" name="nombre_cliente" required>
      

      <label>Marca del automovil:</label>
      <input type="text" name="marca" required>

      <label>Modelo:</label>
      <input type="text" name="modelo" required>

      <label>Color:</label>
      <input type="text" name="color" required>

      <label>Placas:</label>
      <input type="text" name="placas" required>

      <label>Tamano del auto:</label>
      <select name="tamano" required>
        <option value="">-- Selecciona una opcion --</option>
        <option value="Auto Chico">Auto Chico</option>
        <option value="Sedan">Sedan</option>
        <option value="Camioneta">Camioneta</option>
      </select>

      <label>Dia del lavado:</label>
      <input type="date" name="dia" required>

      <label>Horario:</label>
      <select name="horario" required>
        <option value="">-- Selecciona un horario --</option>
        <option value="09:00 AM">09:00 AM</option>
        <option value="11:00 AM">11:00 AM</option>
        <option value="01:00 PM">01:00 PM</option>
        <option value="03:00 PM">03:00 PM</option>
        <option value="05:00 PM">05:00 PM</option>
      </select>

      <label>Datos de la transferencia (referencia / banco):</label>
      <input type="text" name="transferencia" required>

      <label>Adjuntar recibo de pago (imagen):</label>
      <input type="file" name="recibo" required>

      <button type="submit" class="btn_guardar">Guardar Solicitud</button>
    </form>
  </div>

</body>
</html>