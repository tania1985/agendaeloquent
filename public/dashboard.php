
<?php 
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require '../vendor/autoload.php';
use Formacom\Agenda\Models\Contacto;

$contactos = Contacto::where('usuario_id', $_SESSION['usuario_id'])->get();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Agenda</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">Hola, <?= $_SESSION['usuario']; ?></span>
            <a href="../logout.php" class="btn btn-outline-light">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Mis Contactos</h3>
        <a href="crear_contacto.php" class="btn btn-primary">Nuevo Contacto</a>
    </div>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($contactos as $contacto): ?>
            <tr>
                <td><?= htmlspecialchars($contacto->nombre) ?></td>
                <td><?= htmlspecialchars($contacto->telefono) ?></td>
                <td>
                    <a href="editar.php?id=<?= $contacto->contacto_id ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="../eliminar.php?id=<?= $contacto->contacto_id ?>" class="btn btn-sm btn-danger">Borrar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
