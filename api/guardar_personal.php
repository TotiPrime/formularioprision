<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No se recibieron datos válidos']);
    exit;
}

$required = ['nombre_completo', 'ci', 'cargo', 'turno', 'fecha_ingreso', 'rol'];
foreach ($required as $field) {
    if (empty(trim($input[$field] ?? ''))) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "El campo $field es obligatorio"]);
        exit;
    }
}

try {
    $passwordHash = null;
    if (!empty($input['password'])) {
        $passwordHash = password_hash($input['password'], PASSWORD_DEFAULT);
    }

    $sql = "INSERT INTO personal 
        (nombre_completo, ci, fecha_nacimiento, genero, telefono, direccion, correo, cargo, area_trabajo, turno, fecha_ingreso, estado, usuario, password_hash, rol, observaciones)
        VALUES
        (:nombre_completo, :ci, :fecha_nacimiento, :genero, :telefono, :direccion, :correo, :cargo, :area_trabajo, :turno, :fecha_ingreso, :estado, :usuario, :password_hash, :rol, :observaciones)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre_completo' => trim($input['nombre_completo']),
        ':ci' => trim($input['ci']),
        ':fecha_nacimiento' => !empty($input['fecha_nacimiento']) ? $input['fecha_nacimiento'] : null,
        ':genero' => $input['genero'] ?? null,
        ':telefono' => $input['telefono'] ?? null,
        ':direccion' => $input['direccion'] ?? null,
        ':correo' => $input['correo'] ?? null,
        ':cargo' => trim($input['cargo']),
        ':area_trabajo' => $input['area_trabajo'] ?? null,
        ':turno' => trim($input['turno']),
        ':fecha_ingreso' => trim($input['fecha_ingreso']),
        ':estado' => $input['estado'] ?? 'Activo',
        ':usuario' => $input['usuario'] ?? null,
        ':password_hash' => $passwordHash,
        ':rol' => trim($input['rol']),
        ':observaciones' => $input['observaciones'] ?? null
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Personal registrado correctamente en la base de datos',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Ya existe un personal registrado con esa cédula']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al guardar el registro', 'error' => $e->getMessage()]);
    }
}
?>
