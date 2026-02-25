<?php
require __DIR__ . '/includes/funciones.php';

/* 1) Si viene POST con datos de edición (tiene nombre), actualiza */
if ($_POST && isset($_POST['nombre'])) {
    editar_usuario($_POST);
    header("Location: index.php");
    exit;
}

/* 2) Si viene POST solo para seleccionar usuario (desde la pantalla de selección) */
if ($_POST && isset($_POST['id']) && !isset($_POST['nombre'])) {
    header("Location: editar.php?id=" . $_POST['id']);
    exit;
}

/* 3) Si viene GET con id, cargamos ese usuario para editarlo */
$id = $_GET['id'] ?? null;

if ($id) {
    require __DIR__ . '/includes/database.php';
    $sql = "SELECT * FROM usuarios WHERE id = $id;";
    $resultado = mysqli_query($db, $sql);
    $usuario = mysqli_fetch_assoc($resultado);

    if(!$usuario) {
        header("Location: editar.php");
        exit;
    }
} else {
    /* 4) Si NO hay id, mostramos selección */
    $lista = obtener_usuarios();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
<a href="index.php">Inicio</a>
</nav>

<div class="container">

<?php if (!$id): ?>
    <h2>Editar Usuario</h2>
    <p>Selecciona un usuario para editar:</p>

    <form method="POST">
        <select name="id" required>
            <option value="">-- Selecciona --</option>
            <?php while($u = mysqli_fetch_assoc($lista)): ?>
                <option value="<?php echo $u['id']; ?>">
                    <?php echo $u['id'] . " - " . $u['nombre'] . " " . $u['apellido']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Continuar</button>
    </form>

<?php else: ?>

    <h2>Editar Usuario</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

        <input name="nombre" placeholder="Nombre" required value="<?php echo $usuario['nombre']; ?>">
        <input name="apellido" placeholder="Apellido" required value="<?php echo $usuario['apellido']; ?>">
        <input name="email" placeholder="Email" required value="<?php echo $usuario['email']; ?>">
        <input name="telefono" placeholder="Teléfono" value="<?php echo $usuario['telefono']; ?>">
        <input name="direccion" placeholder="Dirección" value="<?php echo $usuario['direccion']; ?>">
        <input name="ciudad" placeholder="Ciudad" value="<?php echo $usuario['ciudad']; ?>">
        <input name="pais" placeholder="País" value="<?php echo $usuario['pais']; ?>">
        <input type="date" name="fecha" value="<?php echo $usuario['fecha_nacimiento']; ?>">

        <select name="genero">
            <option <?php echo ($usuario['genero'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
            <option <?php echo ($usuario['genero'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
        </select>

        <button type="submit">Actualizar</button>
    </form>

<?php endif; ?>

</div>

<script src="build/js/validar.js"></script>
</body>
</html>