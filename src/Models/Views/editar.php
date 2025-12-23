<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require '../vendor/autoload.php';
use Formacom\Agenda\Models\Contacto;

if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$contacto = Contacto::find($_GET['id']);
if(!$contacto || $contacto->usuario_id != $_SESSION['usuario_id']) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../public/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Editar Contacto</h2>
    <form action="../procesar_editar.php" method="POST">
        <input type="hidden" name="id" value="<?= $contacto->contacto_id ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($contacto->nombre) ?>" required>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" value="<?= htmlspecialchars($contacto->telefono) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
