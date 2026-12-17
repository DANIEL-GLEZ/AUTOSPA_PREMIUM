<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Servicios - AutoSpa Premium</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <?php include("cabecera.php"); ?>

  <div class="caja_centro">
    <h2 class="titulo_seccion">Nuestros Servicios y Precios</h2>
    <p class="texto_centro">
      Elige el paquete que mejor se adapte a tu vehiculo. Todos nuestros servicios incluyen secado con microfibra para evitar rayones.
    </p>

    <table class="tabla_servicios">
      <tr>
        <th>Servicio</th>
        <th>Descripcion</th>
        <th>Auto Chico</th>
        <th>Sedan</th>
        <th>Camioneta</th>
      </tr>
      <tr>
        <td class="negrita">Lavado Básico</td>
        <td>Lavado exterior con shampoo neutro, limpieza de rines y secado.</td>
        <td class="precio">$200</td>
        <td class="precio">$250</td>
        <td class="precio">$350</td>
      </tr>
      <tr class="fila_gris">
        <td class="negrita">Lavado Completo</td>
        <td>Lavado exterior, aspirado interior, limpieza de tablero, acondicionado de plásticos, piel, vinil y brillo en llantas.</td>
        <td class="precio">$310</td>
        <td class="precio">$380</td>
        <td class="precio">$550</td>
      </tr>
      <tr>
        <td class="negrita">Lavado + Encerado</td>
        <td>Lavado completo mas aplicacion de cera liquida protectora para brillo extra.</td>
        <td class="precio">$340</td>
        <td class="precio">$450</td>
        <td class="precio">$540</td>
      </tr>
      <tr class="fila_gris">
        <td class="negrita">Lavado de Interiores</td>
        <td>Lavado profundo de asientos, alfombras, puertas, cristales, cielo y desinfeccion de cabina.</td>
        <td class="precio">$450</td>
        <td class="precio">$540</td>
        <td class="precio">$650</td>
      </tr>
    </table>
  </div>

  <div class="caja_centro">
    <div class="lado_izq">
      <img src="imagenes/servicios.jpeg" alt="Paquetes de lavado">
    </div><div class="lado_der">
      <h2>Deseas agendar tu lavado?</h2>
      <p>
        <span class="negrita">Te lleva menos de un minuto ayudarnos para ayudarte en tu próxima visita.</span> <br>Puedes contactarnos para resolver cualquier duda sobre nuestros paquetes, horarios disponibles o servicios especiales para flotillas.
      </p>
      <a href="contacto.php" class="btn_azul">Ir a Contacto</a>
    </div>
  </div>

  <?php include("pie.php"); ?>

</body>
</html>