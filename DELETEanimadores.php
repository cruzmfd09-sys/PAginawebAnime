<?php
require_once "../conexion.php";

// Verificamos si llega el ID por GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Depuración: Descomenta la siguiente línea si quieres confirmar visualmente el ID que está llegando
    // echo "ID recibido: " . $id; exit();

    try {
        $sql = "DELETE FROM animadores WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([$id]);
        
        // Verificamos si realmente se borró algún registro
        if ($stmt->rowCount() > 0) {
            // Éxito: Redireccionar
            header("Location: ../index.php?mensaje=eliminado_exitoso");
            exit();
        } else {
            echo "Aviso: No se encontró ningún registro con el ID: " . htmlspecialchars($id) . " o ya fue eliminado.";
        }
        
    } catch (PDOException $e) {
        // Esto te mostrará si hay un error de base de datos (como una restricción de clave foránea)
        echo "Error de Base de Datos: " . $e->getMessage();
    }
} else {
    echo "Error: No se proporcionó ningún ID en la URL (revisa tu enlace HTML).";
}
?>