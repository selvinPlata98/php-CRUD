<?php
// database.php

require_once 'conn.php';

// 1. Crear la base de datos si no existe
$sql_create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (!$conn->query($sql_create_db)) {
    die("Error al crear la base de datos: " . $conn->error);
}

// Seleccionar la base de datos para las siguientes operaciones
$conn->select_db(DB_NAME);

// 2. Crear la tabla de usuarios si no existe
$sql_create_table = "
CREATE TABLE IF NOT EXISTS usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL
)";
if (!$conn->query($sql_create_table)) {
    die("Error al crear la tabla: " . $conn->error);
}

// 3. Insertar registros de prueba si la tabla está vacía
$sql_check_records = "SELECT COUNT(*) AS count FROM usuarios";
$result = $conn->query($sql_check_records);
if ($result) {
    $row = $result->fetch_assoc();
    if ($row['count'] == 0) {
        $sql_insert_records = "
        INSERT INTO usuarios (nombre) VALUES
        ('Juan Pérez'),
        ('Ana Gómez'),
        ('Carlos López'),
        ('Lupa Carro')";

        if (!$conn->query($sql_insert_records)) {
            die("Error al insertar registros de prueba: " . $conn->error);
        }
    }
}