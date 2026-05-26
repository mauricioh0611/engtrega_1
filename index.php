<?php
/**
 * CRUD Básico - PHP + SQLite
 * Módulo: Integración Continua
 * Operaciones: Crear, Leer, Actualizar, Eliminar
 */

require_once 'db.php';

// =============================================
// MANEJO DE SOLICITUDES (CRUD)
// =============================================

// CREAR - Nueva tarea
if (isset($_POST['crear'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);

    if (!empty($titulo)) {
        $stmt = $db->prepare("INSERT INTO tareas (titulo, descripcion) VALUES (:titulo, :descripcion)");
        $stmt->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion
        ]);
        $mensaje = "Tarea creada exitosamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "El título es obligatorio.";
        $tipo_mensaje = "error";
    }
}

// ACTUALIZAR - Editar tarea existente
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $estado = $_POST['estado'];

    if (!empty($titulo)) {
        $stmt = $db->prepare("UPDATE tareas SET titulo = :titulo, descripcion = :descripcion, estado = :estado WHERE id = :id");
        $stmt->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':estado' => $estado,
            ':id' => $id
        ]);
        $mensaje = "Tarea actualizada exitosamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "El título es obligatorio.";
        $tipo_mensaje = "error";
    }
}

// ELIMINAR - Borrar tarea
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $db->prepare("DELETE FROM tareas WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $mensaje = "Tarea eliminada exitosamente.";
    $tipo_mensaje = "success";
}

// CAMBIAR ESTADO - Marcar como completada/pendiente
if (isset($_GET['cambiar_estado'])) {
    $id = $_GET['cambiar_estado'];
    $stmt = $db->prepare("SELECT estado FROM tareas WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

    $nuevo_estado = ($tarea['estado'] === 'completada') ? 'pendiente' : 'completada';
    $stmt = $db->prepare("UPDATE tareas SET estado = :estado WHERE id = :id");
    $stmt->execute([':estado' => $nuevo_estado, ':id' => $id]);
    $mensaje = "Estado actualizado a: $nuevo_estado";
    $tipo_mensaje = "success";
}

// =============================================
// OBTENER DATOS
// =============================================

// Obtener todas las tareas ordenadas por fecha de creación
$tareas = $db->query("SELECT * FROM tareas ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Si se solicita editar, obtener la tarea específica
$editar_tarea = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $stmt = $db->prepare("SELECT * FROM tareas WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $editar_tarea = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Gestión de Tareas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📋 Gestión de Tareas</h1>
            <p>CRUD Básico con PHP y SQLite</p>
        </header>

        <!-- Mensajes de notificación -->
        <?php if (isset($mensaje)): ?>
            <div class="message <?= $tipo_mensaje ?>">
                <?= htmlspecialchars($mensaje) ?>
                <span class="close-btn" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>

        <!-- Formulario: Crear / Actualizar tarea -->
        <div class="card">
            <h2><?= $editar_tarea ? '✏️ Editar Tarea' : '➕ Nueva Tarea' ?></h2>
            <form method="POST" action="">
                <?php if ($editar_tarea): ?>
                    <input type="hidden" name="id" value="<?= $editar_tarea['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="titulo">Título *</label>
                    <input type="text" name="titulo" id="titulo"
                           value="<?= $editar_tarea ? htmlspecialchars($editar_tarea['titulo']) : '' ?>"
                           placeholder="Ingresa el título de la tarea" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="3"
                              placeholder="Descripción opcional de la tarea"><?= $editar_tarea ? htmlspecialchars($editar_tarea['descripcion']) : '' ?></textarea>
                </div>

                <?php if ($editar_tarea): ?>
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado">
                            <option value="pendiente" <?= $editar_tarea['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="completada" <?= $editar_tarea['estado'] === 'completada' ? 'selected' : '' ?>>Completada</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-actions">
                    <?php if ($editar_tarea): ?>
                        <button type="submit" name="actualizar" class="btn btn-primary">Actualizar Tarea</button>
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="crear" class="btn btn-primary">Crear Tarea</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Listado de tareas -->
        <div class="card">
            <h2>📌 Listado de Tareas</h2>
            <?php if (count($tareas) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Creada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tareas as $tarea): ?>
                                <tr class="<?= $tarea['estado'] === 'completada' ? 'completed' : '' ?>">
                                    <td><?= $tarea['id'] ?></td>
                                    <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                    <td><?= htmlspecialchars($tarea['descripcion'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge <?= $tarea['estado'] === 'completada' ? 'badge-success' : 'badge-warning' ?>">
                                            <?= ucfirst($tarea['estado']) ?>
                                        </span>
                                    </td>
                                    <td><?= $tarea['created_at'] ?></td>
                                    <td class="actions">
                                        <a href="?cambiar_estado=<?= $tarea['id'] ?>"
                                           class="btn btn-sm <?= $tarea['estado'] === 'completada' ? 'btn-warning' : 'btn-success' ?>"
                                           title="Cambiar estado">
                                            <?= $tarea['estado'] === 'completada' ? '↩️' : '✅' ?>
                                        </a>
                                        <a href="?editar=<?= $tarea['id'] ?>"
                                           class="btn btn-sm btn-edit"
                                           title="Editar">✏️</a>
                                        <a href="?eliminar=<?= $tarea['id'] ?>"
                                           class="btn btn-sm btn-delete"
                                           title="Eliminar"
                                           onclick="return confirm('¿Estás seguro de eliminar esta tarea?')">🗑️</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No hay tareas registradas. ¡Crea tu primera tarea!</p>
                </div>
            <?php endif; ?>
        </div>

        <footer>
            <p>Módulo de Integración Continua - CRUD Básico PHP + SQLite</p>
        </footer>
    </div>
</body>
</html>
