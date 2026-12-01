<?php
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

        // 2. Preparar la consulta SQL para recuperar los datos en la tabla categorias
        try {
            $sql = "SELECT id, nombre 
                    FROM categorias
                    ORDER BY nombre ASC
                    ;";

            $result =$conn->query($sql); // Ejecutar la consulta SQL
            $categorias = $result->fetchAll(PDO::FETCH_ASSOC); // Obtener los resultados en un array asociativo

        } catch(PDOException $e) {
            echo "Error: " . $sql . "<br>" . $e->getMessage();
        }

        $conn = null;// Cerrar la conexión a la base de datos

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar Producto</title>
</head>
<body>
    <h1>Insertar Producto</h1>
    <form action="guardar-producto.php" method="post">
        <label for="nombre">Nombre del producto:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>
        <label for="precio">Precio:</label>
        <input type="number" id="precio" name="precio" step="0.01" required>
        <br><br>
        <label for="existencias">Existencias:</label>
        <input type="number" id="existencias" name="existencias" required>  
        <br><br>
        <label for ="categoria">Categoría:</label>
        <select id="categoria" name="categoria" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id'] ?>"><?= $categoria['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <button type="submit">Guardar Producto</button>
    </form>
    
</body>
</html>