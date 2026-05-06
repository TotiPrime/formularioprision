<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT id_personal, nombre_completo, ci, telefono, correo, cargo, area_trabajo, turno, fecha_ingreso, estado, rol, fecha_registro FROM personal ORDER BY id_personal DESC");
    $personal = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'data' => $personal
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al listar el personal',
        'error' => $e->getMessage()
    ]);
}
?>
