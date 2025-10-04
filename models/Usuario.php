<?php
// models/Usuario.php

class Usuario {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Nuevo método para obtener todos los usuarios.
    public function obtenerTodos() {
        $usuarios = []; // Se inicializa un arreglo vacío.
        
        // Consulta SQL para seleccionar todos los registros.
        $sql = "SELECT id, nombre FROM usuario";
        $resultado = $this->conn->query($sql);

        // Si hay resultados, los recorre y los agrega al arreglo.
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $usuarios[] = $fila; // Agrega cada fila al arreglo $usuarios.
            }
        }
        
        return $usuarios; // Devuelve el arreglo con todos los usuarios.
    }

    public function guardarNuevo($nombre, $email) {
        $sql = "INSERT INTO usuario (nombre, email) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $nombre, $email); // "ss" para dos strings
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function eliminarPorId($id) {
        // Consulta DELETE con un marcador de posición (?) para seguridad.
        $sql = "DELETE FROM usuario WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id); // "i" para el ID, que es un entero
        $resultado = $stmt->execute();
        $stmt->close();
        
        return $resultado;
    }


    public function obtenerPorId($id) {
        $sql = "SELECT id, nombre, email FROM usuario WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        return $usuario;
    }

    public function actualizar($id, $nombre, $email) {
        $sql = "UPDATE usuario SET nombre = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        // "ssi" para dos strings y un entero (id)
        $stmt->bind_param("ssi", $nombre, $email, $id); 
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }
}