<?php
include 'conexion.php';

// Guardar nueva nota
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['titulo']) && !empty(trim($_POST['titulo']))) {
    $stmt = $pdo->prepare("INSERT INTO notas (titulo) VALUES (:titulo)");
    $stmt->execute(['titulo' => trim($_POST['titulo'])]);
    header("Location: index.php");
    exit();
}

// Borrar nota por ID
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrar_id'])) {
    $stmt = $pdo->prepare("DELETE FROM notas WHERE id = :id");
    $stmt->execute(['id' => (int) $_POST['borrar_id']]);
    header("Location: index.php");
    exit();
}

$resultado = $pdo->query("SELECT * FROM notas ORDER BY id DESC");
$notas = $resultado->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Primera Base de Datos</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; background: #eef2f7; }
        form.nueva-nota { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 8px; }
        button { padding: 8px 15px; background: #5b6dd4; color: white; border: none; cursor: pointer; border-radius: 4px; }
        ul { list-style: none; padding: 0; }
        li { background: white; padding: 10px; margin-bottom: 8px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .meta { display: flex; align-items: center; gap: 10px; }
        .btn-borrar { background: #e53935; padding: 5px 10px; font-size: 13px; }
    </style>
</head>
<body>

    <h2>🔥Bloc de Factos🔥</h2>

    <form class="nueva-nota" method="POST" action="">
        <input type="text" name="titulo" placeholder="Escribe algo para guardar..." required>
        <button type="submit">Guardar</button>
    </form>

    <ul>
        <?php foreach ($notas as $fila): ?>
            <li>
                <span><?php echo htmlspecialchars($fila['titulo']); ?></span>
                <div class="meta">
                    <small><?php echo htmlspecialchars($fila['fecha']); ?></small>
                    <form method="POST" action="" style="margin: 0;">
                        <input type="hidden" name="borrar_id" value="<?php echo (int) $fila['id']; ?>">
                        <button type="submit" class="btn-borrar">Borrar</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>