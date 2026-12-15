<?php
require_once "conexion.php";
$tabla = str_ireplace('EDIT', '', $_GET['accion'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($tabla)) {
    $id = $_POST['id_registro'] ?? null;
    $campoClave = $_POST['campo_clave'] ?? 'id';

    if ($id) {
        unset($_POST['id_registro'], $_POST['campo_clave']);
        $setPartes = [];
        $valores = [];

        foreach ($_POST as $columna => $valor) {
            $setPartes[] = "{$columna} = ?";
            $valores[] = $valor;
        }

        $valores[] = $id;
        $setSql = implode(', ', $setPartes);
        $sql = "UPDATE {$tabla} SET {$setSql} WHERE {$campoClave} = ?";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($valores);
            header("Location: index.php?accion=ver{$tabla}&mensaje=editado_exitoso");
            exit();
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error al actualizar el registro: " . $e->getMessage() . "</p>";
            echo '<br><a href="index.php?accion=ver' . $tabla . '">Volver</a>';
        }
    }
}
?>
