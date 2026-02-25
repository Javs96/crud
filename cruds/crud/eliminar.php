<?php
require __DIR__ . '/includes/funciones.php';

if ($_POST && isset($_POST['id'])) {
    eliminar_usuario($_POST);
    header("Location: index.php");
    exit;
}

$lista = obtener_usuarios();
?>

<!DOCTYPE html>
<html>
<head>
<title>Eliminar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
<a href="index.php">Inicio</a>
</nav>

<div class="container">
    <h2>Eliminar Usuario</h2>
    <p>Selecciona un usuario para eliminar:</p>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Acción</th>
        </tr>

        <?php while($u = mysqli_fetch_assoc($lista)): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['nombre']; ?></td>
            <td><?php echo $u['apellido']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                    <button type="submit" onclick="return confirm('¿Eliminar usuario?')">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>