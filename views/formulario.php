<!DOCTYPE html>
<html>
<head>
    <title>
        <?php echo isset($modo_edicion) && $modo_edicion ? 'Editar Usuario' : 'Nuevo Usuario'; ?>
    </title>
</head>
<body>
    <a href="/perfil">atras</a>
    <h1>
        <?php echo isset($modo_edicion) && $modo_edicion ? 'Editar Usuario' : 'Crear Nuevo Usuario'; ?>
    </h1>
    
    <form action="<?php echo isset($modo_edicion) && $modo_edicion ? '/editar_usuario' : '/nuevo_usuario'; ?>" method="POST">
        
        <?php if ($usuario['id']): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
        <?php endif; ?>
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" 
               value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required><br><br>
        
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" 
               value="<?php echo htmlspecialchars($usuario['email']); ?>" required><br><br>
        
        <button type="submit">
            <?php echo isset($modo_edicion) && $modo_edicion ? 'Actualizar' : 'Guardar'; ?>
        </button>
    </form>
</body>
</html>