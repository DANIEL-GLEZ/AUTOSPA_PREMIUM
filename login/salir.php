<?php
session_start();
session_destroy();

echo '
  <script>
    alert("Has cerrado sesion correctamente");
    location.href = "index.php";
  </script>
';
?>