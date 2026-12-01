<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sintaxis de PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: blue;
        }

        h1 {
            color: #333;
        }

        p {
            font-size: 16px;
        }
    </style>
</head>

<body>
    <?php
    // Sintaxis de PHP
    /*
        Este es un comentario de varias líneas
        que explica la sintaxis básica de PHP.
    */
    $hola = "Hola, mundo!"; // Variable de tipo string
    $entera = 42; // Variable de tipo entero
    $decimal = 3.14; // Variable de tipo flotante
    $booleano = true; // Variable de tipo booleano

    echo "<h1>Ejemplo de Sintaxis de PHP</h1>";
    echo "La variable hola contiene: " . $hola; // Imprime "Hola, mundo!"
    echo "<br>"; // Salto de línea en HTML
    echo "La variable entera contiene: $entera"; // Imprime 42
    echo "<br>"; // Salto de línea en HTML
    echo 'La variable decimal contiene: ' . $decimal; // Imprime 3.14
    echo "<br>"; // Salto de línea en HTML
    echo "La variable booleano contiene: $booleano"; // Imprime 1 (true se representa como 1)

    echo "<br>";

    echo "<h2>Ejemplo de Arreglos</h2>";
    $arreglo = array("manzana", "banana", "cereza","durazno");

    $arregloAsociativo = array("nombre" => "Juan", "edad" => 30, "ciudad" => "Madrid");

    echo "El primer elemento del arreglo es: " . $arreglo[0]; // Imprime "manzana"
    echo "<br>";
    echo "El primer elemento del arreglo Asociativo es: " . $arregloAsociativo["nombre"]; // Imprime "Juan"

    echo "<br>";

    for(
        $i = 0; // Inicialización del contador
    $i < count($arreglo); // Condición para continuar el bucle
    $i++ // Incremento del contador
    ) {
        echo "Elemento $i: " . $arreglo[$i] . "<br>";
    }

    foreach ($arreglo as $fruta) {// Itera sobre cada elemento del arreglo
        echo "Fruta: $fruta<br>";
    }

    $arregloAsociativo["nombre"] = "Pedro"; // Modifica el valor de la clave "nombre"
    foreach ($arregloAsociativo as $clave => $valor) {// Itera sobre cada elemento del arreglo asociativo
        echo "Clave: $clave, Valor: $valor<br>";
    }

    echo "<h2>Ejemplo de Funciones</h2>";

    function calcularTotal(&$descuento,$precio,$unidades=1){ // Función para calcular el total de una compra
        if ($precio>=50 and $precio <=100){
            $descuento = 0.1; // 10% de descuento
        } elseif($precio<=20){
            $descuento = 0.05; // 5% de descuento
        }// end if


        /* switch($precio){
            case 50:
                $descuento = 0.1;
                break;
            case 20:
                $descuento = 0.05;
                break;
        } */

        $total = $precio * $unidades;
        $total = $total - ($total * $descuento);

        return $total;
    }// end function

    $descuento=0;

    echo "El total de la compra es: $" . calcularTotal($descuento,50, 5);
    echo "<br>";
    echo "El descuento aplicado es: " . ($descuento * 100) . "%";
    echo "<br>";
    echo "El total de la compra es: $" . calcularTotal($descuento, 20);
    echo "<br>";
    echo "El descuento aplicado es: " . ($descuento * 100) . "%";

    ?>
</body>

</html>