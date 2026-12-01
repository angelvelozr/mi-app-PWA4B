<?php
    function validar_datos($data) {
        $data = trim($data);// Eliminar espacios en blanco al inicio y al final
        $data = stripslashes($data); // Eliminar barras invertidas
        $data = htmlspecialchars($data); // Convertir caracteres especiales en entidades HTML
        return $data;
    }   

    if ($_POST){// Verificar si se envio el formulario
        $nombre = validar_datos($_POST["nombre"]); // Eliminar espacios en blanco al inicio y al final
        $precio = validar_datos($_POST["precio"]);
        $existencias = validar_datos($_POST["existencias"]);
        $categoria = validar_datos($_POST["categoria"]);

        // 1. Configuración de la conexión a la base de datos

        $servername = "localhost"; // Cambiar por el nombre del servidor de la base de datos
        $username = "root";// Cambiar por el nombre de usuario de la base de datos
        $password = "4321";// Cambiar por la contraseña de la base de datos
        $dbname = "mitienda"; // Cambiar por el nombre de la base de datos

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);// Crear una nueva conexión PDO
            // set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);// Configurar el modo de error de PDO a excepción
            echo "Conexión Exitosa"; // Mensaje de éxito de conexión
        } catch(PDOException $e) {
            echo "Conexión Fallida: " . $e->getMessage(); // Mensaje de error de conexión
        }

        // 2. Preparar la consulta SQL para insertar los datos en la tabla productos
        try {
            $sql = "INSERT INTO productos (id, nombre, precio, stock, categoria_id) 
                                    VALUES (NULL, '$nombre', $precio, $existencias, $categoria);";
            $conn->exec($sql); // Ejecutar la consulta SQL
            echo "Nuevo registro creado exitosamente"; // Mensaje de éxito de inserción
        } catch(PDOException $e) {
            echo "Error: " . $sql . "<br>" . $e->getMessage();
        }

        $conn = null;// Cerrar la conexión a la base de datos

    }

?>