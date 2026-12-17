<?php
require "seguridad.php";
require "conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver Solicitudes - AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

  <?php include("cabecera.php"); ?>

  <div class="contenido_admin">
    <div class="barra_superior_tabla">
      <h3 class="titulo_admin">Solicitudes de Lavado Registradas</h3>
      <input type="text" id="buscador_solicitudes" class="buscador_tabla" placeholder="🔍 Buscar por cliente, placas o auto...">
    </div>

    <table class="tabla_admin" cellspacing="0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Automovil</th>
          <th>Color</th>
          <th>Placas</th>
          <th>Tamano</th>
          <th>Dia y Horario</th>
          <th>Transferencia</th>
          <th>Recibo</th>
          <th>Estado</th>
          <th>Accion</th>
        </tr>
      </thead>
      <tbody id="cuerpo_tabla">
        <?php
        $consulta = "SELECT * FROM solicitudes ORDER BY id DESC";
        $resultado = mysqli_query($conectar, $consulta);

        while ($fila = mysqli_fetch_array($resultado)) {
          $estado_actual = $fila['estado'];
          $clase_estado = "estado_pendiente";
          if ($estado_actual == "En Proceso") $clase_estado = "estado_proceso";
          if ($estado_actual == "Listo") $clase_estado = "estado_listo";
        ?>
          <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre_cliente']; ?></td>
            <td><?php echo $fila['marca'] . " " . $fila['modelo']; ?></td>
            <td><?php echo $fila['color']; ?></td>
            <td><?php echo $fila['placas']; ?></td>
            <td><?php echo $fila['tamano']; ?></td>
            <td><?php echo $fila['dia'] . "<br>" . $fila['horario']; ?></td>
            <td><?php echo $fila['transferencia']; ?></td>
            <td>
              <a href="<?php echo $fila['recibo']; ?>" target="_blank">
                <img src="<?php echo $fila['recibo']; ?>" class="foto_recibo">
              </a>
            </td>
            <td>
              <form action="cambiar_estado.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                <select name="estado" class="select_estado <?php echo $clase_estado; ?>" onchange="this.form.submit()">
                  <option value="Pendiente" <?php if ($estado_actual == 'Pendiente') echo 'selected'; ?>>Pendiente</option>
                  <option value="En Proceso" <?php if ($estado_actual == 'En Proceso') echo 'selected'; ?>>En Proceso</option>
                  <option value="Listo" <?php if ($estado_actual == 'Listo') echo 'selected'; ?>>Listo</option>
                </select>
              </form>
            </td>
            <td>
              <a href="#" class="btn_eliminar" onclick="confirmarEliminar(<?php echo $fila['id']; ?>); return false;">Eliminar</a>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </div>

  <script>
    // Buscador en tiempo real sin recargar la página
    document.getElementById("buscador_solicitudes").addEventListener("keyup", function () {
      const texto = this.value.toLowerCase();
      const filas = document.querySelectorAll("#cuerpo_tabla tr");

      filas.forEach(fila => {
        const contenido = fila.textContent.toLowerCase();
        fila.style.display = contenido.includes(texto) ? "" : "none";
      });
    });

    // Confirmación con SweetAlert2
    function confirmarEliminar(id) {
      Swal.fire({
        title: "¿Eliminar esta solicitud?",
        text: "Esta acción no se puede deshacer.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "eliminar_solicitud.php?id=" + id;
        }
      });
    }
  </script>

</body>
</html>