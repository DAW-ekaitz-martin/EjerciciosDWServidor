<?php
    session_start();
    require_once '_comun.php';
    if(!isset($_SESSION['tareas'])) {
        $_SESSION['tareas'] = [];
    }
    if(!isset($_SESSION['contador'])) {
        $contador = 1;
    }
    try {
        $titulo = json_decode(
            file_get_contents('php://input'),
            true, 512, JSON_THROW_ON_ERROR
        );
        if(str_lengtrim($titulo['titulo']) < 1 || trim($titulo['titulo']) > 100) {
            error_respuesta("El titulo no cumple los requisitos", 422, $titulo);
        }
        array_push($_SESSION['tareas'], ['id' => $contador, 'titulo' => $titulo]);
        $contador++;
        http_response_code(201);
        echo json_encode(['ok'=>true, 'tareas'=>$_SESSION['tareas']]);
    } catch (Exception $e) {
        error_respuesta("JSON no válido", 400);
    }
    
?>