<?php
// controllers/formulario_controller.php


function procesarFormulario() {
    // Si la petición es POST, procesa los datos del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once ROOT_PATH . '/database.php';
        require_once ROOT_PATH . '/models/Usuario.php';

        $nombre = htmlspecialchars($_POST['nombre']);
        $email = htmlspecialchars($_POST['email']);

        $usuario_model = new Usuario($conn);
        
        // Lógica para guardar el nuevo usuario en la base de datos
        $exito = $usuario_model->guardarNuevo($nombre, $email);

        // Pasamos el resultado y los datos a la vista
        require_once ROOT_PATH . '/view/formulario.php';
        
        $conn->close();

    } else {
        // Si es una petición GET, mostramos la vista del formulario
        require_once ROOT_PATH . '/view/formulario.php';
    }
}