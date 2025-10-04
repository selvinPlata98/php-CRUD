<?php
// create_tables.php
echo "¡Script en ejecución! <br>"; 
// Incluye el archivo de conexión para reutilizar el objeto $conn
require_once 'database.php';

// Array con los comandos SQL para crear las tablas
$sql_commands = [
    "CREATE TABLE IF NOT EXISTS usuario  (
        id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE
    )",
];

// Recorre y ejecuta cada comando SQL del array
foreach ($sql_commands as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Tabla creada correctamente.<br>";
    } else {
        echo "Error al crear la tabla: " . $conn->error . "<br>";
    }
}

// Cierra la conexión de forma segura, ahora que ya no se necesita
$conn->close();

echo "Proceso de creación de tablas finalizado.";