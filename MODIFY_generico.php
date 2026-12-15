<?php
require_once "conexion.php";
$id = isset($_GET['id']) ? $_GET['id'] : '';
$campoClave = isset($_GET['campo']) ? $_GET['campo'] : 'id';
$tabla = str_ireplace('MODIFY', '', $_GET['accion'] ?? '');

if (!$id || !$tabla) {
    echo "<p style='color:red;'>Faltan parámetros para la modificación.</p>";
    return;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM {$tabla} WHERE {$campoClave} = ?");
    $stmt->execute([$id]);
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$registro) {
        echo "<p style='color:red;'>Registro no encontrado.</p>";
        return;
    }

    echo "<h2>Modificar registro de $tabla (ID: $id)</h2>";
    echo '<form action="index.php?accion=EDIT' . $tabla . '" method="POST">';
    echo '<input type="hidden" name="id_registro" value="' . htmlspecialchars($id) . '">';
    echo '<input type="hidden" name="campo_clave" value="' . htmlspecialchars($campoClave) . '">';

    foreach ($registro as $columna => $valor) {
        echo '<div style="margin-bottom: 10px;">';
        echo '<label><strong>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $columna))) . ':</strong></label><br>';
        
        if ($columna === $campoClave) {
            echo '<input type="text" value="' . htmlspecialchars($valor) . '" disabled style="width: 100%; padding: 6px; background: #eee;">';
            echo '<input type="hidden" name="' . htmlspecialchars($columna) . '" value="' . htmlspecialchars($valor) . '">';
        } else {
            echo '<input type="text" name="' . htmlspecialchars($columna) . '" value="' . htmlspecialchars($valor) . '" style="width: 100%; padding: 6px;">';
        }
        echo '</div>';
    }

    echo '<button type="submit" style="background: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">Guardar Cambios</button>';
    echo '</form>';
    echo '<br><a href="index.php?accion=ver' . $tabla . '">Volver</a>';

} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
