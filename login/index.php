<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Acceso Admin - AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <div class="caja_login">
    <h2>PANEL ADMINISTRATIVO</h2>
    <p>AUTOSPA PREMIUM</p>

    <form action="autentificar.php" method="post">
      <label>Usuario:</label>
      <input type="text" name="usuario" placeholder="Escribe tu usuario" required>

      <label>Contrasena:</label>
      <input type="password" name="contrasena" placeholder="Escribe tu contrasena" required>

      <button type="submit" class="btn_entrar">Iniciar Sesion</button>
    </form>

    <a href="../index.php" class="link_volver">&lt;&lt; Volver al sitio web</a>
  </div>

</body>
</html>