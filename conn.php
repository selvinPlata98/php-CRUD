<?php
// database.php

// Define las constantes de la conexión
define('DB_HOST', 'localhost');
define('DB_USER', 'analisis');
define('DB_PASS', 'analisis2024'); 
define('DB_NAME', 'php');

// Conexión a MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verifica la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}