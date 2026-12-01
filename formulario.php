<form method="post" action="">
  <input type="text" name="nombre">
  <button>Enviar</button>
</form>
<?php

$nombre = trim($_POST["nombre"] ?? "");

if ($nombre === "") {
  echo "* Escribe tu nombre en la caja de texto";
} else {
  echo "Hola " . htmlspecialchars($nombre);
}

?>

