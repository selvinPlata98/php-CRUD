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

/*function procesarFormulario() {
    global $conn; // Nuevamente, necesitamos 'global' para la conexión

    // Si el formulario fue enviado (petición POST)

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);

    $usuario_model = new Usuario($conn);
    $exito = $usuario_model->guardarNuevo($nombre, $email);

    //Pasa el resultado a una vista diferente

    require_once ROOT_PATH . '/views/formulario.php';

    } else {
 // Si es una petición GET, muestra el formulario
    require_once ROOT_PATH . '/views/formulario.php';

    }

 
}*/

function eliminarUsuario() {
    global $conn;
    
    // 1. Obtiene el ID del usuario a borrar desde la URL (o formulario POST).
    // Usaremos $_GET para un enlace simple, es mejor para borrado con un ID.
    $usuario_id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
    
    
    if ($usuario_id > 0) {
        // Asegúrate de que el modelo Usuario esté disponible (asumimos que sí por el require_once en el router)
        $usuario_model = new Usuario($conn); 
        $exito = $usuario_model->eliminarPorId($usuario_id);
        
        if ($exito) {
            // Guarda el mensaje de éxito
            $_SESSION['message'] = "Usuario con ID {$usuario_id} eliminado correctamente. ✅";
        } else {
            // Guarda un mensaje de error si el modelo falló
             $_SESSION['message'] = "❌ Error: No se pudo eliminar el usuario con ID {$usuario_id} (puede que no exista).";
        }
    } else {
        // Guarda un mensaje de error si el ID no es válido
         $_SESSION['message'] = "❌ Error: ID de usuario no válido o no proporcionado.";
    }
    // 2. Redirige a la página de perfil para mostrar la lista actualizada.
    header("Location: /perfil");
    exit();
}

function formularioUsuario() {
    global $conn;
    // Inicia la sesión para mensajes (ya lo habías hecho)
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Inicializa la variable de usuario para la vista
    $usuario = ['id' => null, 'nombre' => '', 'email' => ''];
    $modo_edicion = false;
    
    // Caso 1: Procesamiento del formulario (POST)
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $nombre = htmlspecialchars($_POST['nombre']);
        $email = htmlspecialchars($_POST['email']);
        
        $usuario_model = new Usuario($conn);
        
        if ($id > 0) {
            // Lógica de ACTUALIZACIÓN (ya existe el ID)
            $exito = $usuario_model->actualizar($id, $nombre, $email);
            $mensaje = $exito ? "Usuario actualizado correctamente. ✅" : "❌ Error al actualizar el usuario.";
        } else {
            // Lógica de INSERCIÓN (ID es 0 o nulo)
            $exito = $usuario_model->guardarNuevo($nombre, $email);
            $mensaje = $exito ? "Usuario creado correctamente. ✅" : "❌ Error al crear el usuario.";
        }
        
        $_SESSION['message'] = $mensaje;
        header("Location: /perfil"); 
        exit(); 

    } 
    // Caso 2: Mostrar el formulario (GET)
    else {
        $id_a_editar = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if ($id_a_editar > 0) {
            $usuario_model = new Usuario($conn);
            $datos_cargados = $usuario_model->obtenerPorId($id_a_editar);
            
            if ($datos_cargados) {
                // Modo EDICIÓN: carga los datos existentes
                $usuario = $datos_cargados;
                $modo_edicion = true;
            } else {
                // ID no encontrado, redirige para crear
                $_SESSION['message'] = "❌ Error: ID de usuario no encontrado.";
                header("Location: /perfil");
                exit();
            }
        }
        
        // Incluye la vista de formulario, que usará la variable $usuario
        require_once ROOT_PATH . '/views/formulario.php';
    }
}