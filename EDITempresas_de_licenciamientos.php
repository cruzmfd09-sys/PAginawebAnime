<?php
require_once 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Error: ID no proporcionado.");
}

$stmtPK = $pdo->query("SHOW KEYS FROM `empresas_de_licenciamientos` WHERE Key_name = 'PRIMARY'");
$pkRow = $stmtPK->fetch(PDO::FETCH_ASSOC);
$primaryKey = $pkRow['Column_name'] ?? 'id';

$stmt = $pdo->prepare("SELECT * FROM `empresas_de_licenciamientos` WHERE `$primaryKey` = ?");
$stmt->execute([$id]);
$registro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$registro) {
    die("Error: Registro no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar empresas_de_licenciamientos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f8f9fa; }
        .container { max-width: 600px; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { color: #333; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #555; }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 20px; background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        a { display: inline-block; margin-top: 15px; text-decoration: none; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar registro en: empresas_de_licenciamientos</h2>
        <form action="index.php?accion=MODIFYempresas_de_licenciamientos" method="POST">
            <input type="hidden" name="id_registro" value="<?php echo htmlspecialchars($registro[$primaryKey]); ?>">
            <input type="hidden" name="primary_key" value="<?php echo htmlspecialchars($primaryKey); ?>">

            <?php foreach ($registro as $columna => $valor): ?>
                <?php if ($columna === $primaryKey) continue; ?>
                <label for="<?php echo $columna; ?>"><?php echo ucfirst(str_replace('_', ' ', $columna)); ?>:</label>
                <input type="text" id="<?php echo $columna; ?>" name="<?php echo $columna; ?>" value="<?php echo htmlspecialchars($valor ?? ''); ?>">
            <?php endforeach; ?>
            <button type="submit">Actualizar Registro</button>
        </form>
        <br>
        <a href="index.php">&larr; Volver al panel</a>
    </div>
</body>
</html>
