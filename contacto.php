<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contacto - AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

  <?php include("cabecera.php"); ?>

  <div class="caja_centro">
    <h2 class="titulo_seccion">Contactanos</h2>
    <p class="texto_centro">
      ¿Tienes dudas sobre nuestros paquetes o horarios? Escribenos y te responderemos a la brevedad.
    </p>

    <div class="caja_contacto">
      <form id="formulario_contacto" action="" method="post">
        <label>Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre">

        <label>Correo electronico:</label>
        <input type="text" id="correo" name="correo" placeholder="ejemplo@correo.com">

        <label>Telefono:</label>
        <input type="text" id="telefono" name="telefono" placeholder="999 123 4567">

        <label>Mensaje:</label>
        <textarea id="mensaje" name="mensaje" placeholder="Escribe tu duda o comentario"></textarea>

        <label>¿Ya eres cliente?</label>
        <div class="caja_radio">
          <input type="radio" name="cliente" value="Si"> Si
          <input type="radio" name="cliente" value="No"> No
        </div>

        <button type="button" id="btn_enviar" class="btn_enviar">Enviar Mensaje</button>
      </form>
    </div>
  </div>

  <?php include("pie.php"); ?>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    function alertaError(mensaje, campo) {
      Swal.fire({
        icon: "warning",
        title: "Verifica tus datos",
        text: mensaje,
        confirmButtonColor: "#0099cc"
      }).then(() => {
        if (campo) $(campo).focus();
      });
    }

    $("#btn_enviar").click(function () {

      if ($("#nombre").val().trim() == "") {
        alertaError("Escribe tu nombre completo", "#nombre");
        return false;
      }

      if ($("#correo").val().trim() == "") {
        alertaError("Escribe tu correo electrónico", "#correo");
        return false;
      }

      let expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!expresion.test($("#correo").val().trim())) {
        alertaError("Escribe un correo válido", "#correo");
        return false;
      }

      if ($("#telefono").val().trim() == "") {
        alertaError("Escribe tu teléfono", "#telefono");
        return false;
      }

      if ($("#mensaje").val().trim() == "") {
        alertaError("Escribe un mensaje", "#mensaje");
        return false;
      }

      if (!$("input[name='cliente']").is(":checked")) {
        alertaError("Selecciona si ya eres cliente", null);
        return false;
      }

      Swal.fire({
        icon: "success",
        title: "¡Mensaje enviado!",
        text: "Gracias por contactarnos, te responderemos muy pronto.",
        confirmButtonColor: "#0099cc"
      }).then(() => {
        $("#formulario_contacto")[0].reset();
      });

    });
  </script>

</body>
</html>