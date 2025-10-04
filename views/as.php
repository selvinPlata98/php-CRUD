<?php

// controllers/main_controller.php



// Este archivo contiene todas las funciones para las diferentes rutas.

// Incluimos las dependencias una sola vez, al principio.

require_once ROOT_PATH . '/database.php';

require_once ROOT_PATH . '/models/Usuario.php';



// La función para la ruta '/perfil'

function mostrarPerfil() {

 global $conn ; // Debemos usar 'global' para acceder a la variable $conn



$usuario_model = new Usuario($conn);

$usuarios = $usuario_model->obtenerTodos();



require_once ROOT_PATH . '/views/perfil.php';

}



// La función para la ruta '/formulario'

function procesarFormulario() {
global $conn; // Nuevamente, necesitamos 'global' para la conexión



// Si el formulario fue enviado (petición POST)

if ($_SERVER["REQUEST_METHOD"] === "POST") {

 $nombre = htmlspecialchars($_POST['nombre']);

 $email = htmlspecialchars($_POST['email']);



 $usuario_model = new Usuario($conn);

 $exito = $usuario_model->guardarNuevo($nombre, $email);



//Pasa el resultado a una vista diferente

require_once ROOT_PATH . '/views/formulario_enviado.php';

 } else {

 // Si es una petición GET, muestra el formulario

 require_once ROOT_PATH . '/views/formulario.php';

 }

}