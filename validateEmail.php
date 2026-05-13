<?php
    // Indicamos que la respuesta será un JSON
    header('Content-Type: application/json');

    function validateEmail($email) {
        // 1. Sanear (eliminar caracteres raros)
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        // 2. Validar formato
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result = $email;
        } else {
            $result = "ERROR: Email inválido";
        }
        return $result;
    }

    // Recogemos el dato ennviado por JavaScript (por ejemplo, vía POST)
    $input = json_decode(file_get_contents('php://input'), true);
    $response = ['status' => 'error', 'message' => 'Dato no válido'];
    $dato = $input['email'] ?? 'nada';
    $response = [
        'status' => 'success',
        'data' => validateEmail($dato)
    ];
    // Devolvemos el resultado estructurado
    echo json_encode($response);
?>