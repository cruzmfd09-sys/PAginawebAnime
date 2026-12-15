<?php
require_once "conexion.php";
try {
    $stmt = $pdo->query("SELECT * FROM empresas_de_licenciamientos");
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error al cargar la tabla: " . $e->getMessage() . "</p>";
    $registros = [];
}
?>
<div>
    <h2>Listado de empresas_de_licenciamientos</h2>
    <a href="index.php?accion=formularioempresas_de_licenciamientos" style="background: #28a745; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">Nuevo Registro</a>
    <br><br>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <?php if (!empty($registros)): ?>
                    <?php foreach (array_keys($registros[0]) as $columna): ?>
                        <th><?php echo htmlspecialchars($columna); ?></th>
                    <?php endforeach; ?>
                    <th>Acciones</th>
                <?php else: ?>
                    <th>Registros</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($registros)): ?>
                <?php foreach ($registros as $row): ?>
                    <tr>
                        <?php 
                        $id_valor = "";
                        $id_campo_actual = "id";
                        foreach ($row as $key => $val): 
                            if (stripos($key, 'id') !== false && $id_valor === "") {
                                $id_valor = $val;
                                $id_campo_actual = $key;
                            }
                        ?>
                            <td><?php echo htmlspecialchars($val); ?></td>
                        <?php endforeach; ?>
                        <td style="white-space: nowrap;">
                            <?php if (!empty($id_valor)): ?>
                                <a href="index.php?accion=DELETEempresas_de_licenciamientos&id=<?php echo $id_valor; ?>&campo=<?php echo $id_campo_actual; ?>" onclick="return confirm('¿Estás seguro de eliminar este registro?');" style="color: #ff4d4d; text-decoration: none; margin-right: 5px; font-weight: bold;">[Eliminar]</a>
                                <a href="index.php?accion=MODIFYempresas_de_licenciamientos&id=<?php echo $id_valor; ?>&campo=<?php echo $id_campo_actual; ?>" style="color: #ffad33; text-decoration: none; margin-right: 5px; font-weight: bold;">[Modificar]</a>
                                <a href="index.php?accion=EDITempresas_de_licenciamientos&id=<?php echo $id_valor; ?>&campo=<?php echo $id_campo_actual; ?>" style="color: #3399ff; text-decoration: none; font-weight: bold;">[Editar]</a>
                            <?php else: ?>
                                <span style="color: gray;">Sin ID</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="100" style="text-align: center;">No hay registros en esta tabla.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
