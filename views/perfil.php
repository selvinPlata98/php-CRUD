<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
</head>
<style>
    
</style>
<body>
    <h1>Lista de Usuarios</h1>
    <h1>Lista de Usuarios</h1>
    <a href="/nuevo_usuario">formulario</a>
    <a href="/perfil" style="border= solid">perfil</a>
    <ul>
       
        <?php foreach ($usuarios as $usuario): ?>
            <li>ID: <?php echo htmlspecialchars($usuario['id']); ?>, Nombre: <?php echo htmlspecialchars($usuario['nombre']); ?> <a href="/eliminar_usuario?id=<?php echo htmlspecialchars($usuario['id']); ?>" 
                   onclick="return confirm('¿Estás seguro de que quieres eliminar a <?php echo htmlspecialchars($usuario['nombre']); ?>?');"
                   style="color: red; margin-left: 20px; border: double">
                    [ BORRAR ]
                </a>
                <a href="/editar_usuario?id=<?php echo htmlspecialchars($usuario['id']); ?>" 
               style="color: blue; margin-left: 10px;">
                [ EDITAR ]
            </a>
            </a></li>
            
        <?php endforeach; ?>
    </ul>

</body>
</html>