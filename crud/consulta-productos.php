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

        // 2. Preparar la consulta SQL para recuperar los datos en la tabla productos
        try {
            $sql = "SELECT p.id, p.nombre, p.precio, p.stock, p.categoria_id, c.nombre AS categoria_nombre
                    FROM productos AS p
                    INNER JOIN categorias AS c ON p.categoria_id = c.id
                    ORDER BY p.nombre ASC
                    ;";

            $result =$conn->query($sql); // Ejecutar la consulta SQL
            $productos = $result->fetchAll(PDO::FETCH_ASSOC); // Obtener los resultados en un array asociativo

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
    <title>Consulta de Productos</title>
</head>
<body>
    <h1>Consulta de Productos</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Existencias</th>
                <th>Categoría ID</th>
                <th>Nombre Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= $producto['id'] ?></td>
                    <td><?php echo $producto['nombre']; ?></td>
                    <td><?= $producto['precio'] ?></td>
                    <td><?= $producto['stock'] ?></td>
                    <td><?= $producto['categoria_id'] ?></td>
                    <td><?= $producto['categoria_nombre'] ?></td>
                    <td>
                        <a href="editar-producto.php?id=<?= $producto['id'] ?>">Editar</a>
                        <a href="eliminar-producto.php?id=<?= $producto['id'] ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
</body>
</html>