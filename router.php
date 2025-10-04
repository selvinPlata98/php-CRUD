<?php
// router.php

// Define las URLs y el nombre de la función que las manejará.
$rutas = [
    '/perfil' => 'mostrarPerfil',
   // '/formulario' => 'procesarFormulario',
    '/eliminar_usuario' => 'eliminarUsuario', // <--- Función en perfil_controller
    '/nuevo_usuario' => 'formularioUsuario',
    '/editar_usuario' => 'formularioUsuario',
    '/productos' => 'mostrarProductos',
    '/compra' => 'procesarCompra' 
];

// Obtiene la URL solicitada (sin parámetros).
$ruta_solicitada = $_SERVER['REQUEST_URI'];
$ruta_solicitada = strtok($ruta_solicitada, '?');

// Verifica la ruta y carga el controlador/función correspondiente
if (array_key_exists($ruta_solicitada, $rutas)) {
    
    // Lógica para incluir el archivo del controlador
    if (in_array($ruta_solicitada, ['/perfil', '/formulario', '/eliminar_usuario','/nuevo_usuario', '/editar_usuario'])) {
        // Incluye el controlador de perfil, que contiene las tres funciones
        require_once ROOT_PATH . '/controllers/perfil_controller.php'; 
    } elseif ($ruta_solicitada == '/productos') {
        require_once ROOT_PATH . '/controllers/productos_controller.php';
    } elseif ($ruta_solicitada == '/compra') { 
        require_once ROOT_PATH . '/controllers/compra_controller.php';
    } 
    // Nota: El 'else' final no es necesario aquí, ya que el 404 está abajo.
    
    // Obtiene y llama a la función
    $funcion_a_llamar = $rutas[$ruta_solicitada];

    if (function_exists($funcion_a_llamar)) {
        $funcion_a_llamar(); 
    } else {
        http_response_code(500);
        echo "<h1>Error 500: La función controladora '{$funcion_a_llamar}' no existe.</h1>";
    }

} else {
    // Manejo de error 404
    http_response_code(404);
    echo "<h1>404 - Página no encontrada</h1>";
}