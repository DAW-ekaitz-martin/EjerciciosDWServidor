<?php
    require_once '_comun.php';
    header('Content-Type: application/json; charset=utf-8');
    session_start();
    if(!isset($_SESSION['id'])) {
        $_SESSION['id'] = 1;
    }
    if(!isset($_SESSION['tareas'])) {
        $_SESSION['tareas'] = [];
    }
    try {
        if($_SERVER['REQUEST_METHOD'] === 'GET') {
            echo json_encode(['ok'=> true, 'tareas' => $_SESSION['tareas']],JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $tituloTarea = json_decode(
                file_get_contents('php://input'),
                    true, 512, JSON_THROW_ON_ERROR
            );//Devuleve false si no ha podido recuperar el dato.
            if(!is_string($tituloTarea['titulo']) || trim($tituloTarea['titulo']) === '') {
                error_respuesta('Contenido inválido',422);
            }
            array_push($_SESSION['tareas'], ['id' => $_SESSION['id'], 'titulo' => $tituloTarea['titulo']]);
            $_SESSION['id'] ++;
            http_response_code(201);
            echo json_encode(['ok'=> true]);
        } else {
            error_respuesta('Método incorrecto',405);
        }
    } catch (Exception $e) {
        error_respuesta('JSON roto',400);
    }
    
?>