<?php
// MODIFYtipo_personajes.php
require_once 'conexion.php';

$primaryKey = $_POST['primary_key'] ?? 'id';
$id = $_POST['id_registro'] ?? $_POST[$primaryKey] ?? $_GET[$primaryKey] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $stmtCol = $pdo->query("SHOW COLUMNS FROM `tipo_personajes`");
    $columnas = $stmtCol->fetchAll(PDO::FETCH_ASSOC);
    
    $setClauses = [];
    $params = [];
    
    foreach ($columnas as $col) {
        $colName = $col['Field'];
        if ($colName === $primaryKey) continue;
        
        if (isset($_POST[$colName])) {
            $setClauses[] = "`$colName` = ?";
            $params[] = $_POST[$colName];
        }
    }
    
    $params[] = $id;
    $setSql = implode(', ', $setClauses);
    $sql = "UPDATE `tipo_personajes` SET $setSql WHERE `$primaryKey` = ?";
    
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute($params);
        echo "<script>window.location.href='index.php?mensaje=actualizado';</script>";
        exit();
    } catch (PDOException $e) {
        echo "<div style='padding: 20px; font-family: Arial;'><h3>Error al actualizar:</h3> " . $e->getMessage() . "<br><br><a href='index.php'>Volver al panel</a></div>";
    }
} else {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}
