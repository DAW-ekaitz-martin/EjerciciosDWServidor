<?php
    declare(strict_types=1);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require '_comun.php';
    header('Content-Type: application/json; charset=utf-8');

    //Comprobar método
    $metodosPermitidos = ["POST"];
    metodo_permitido($metodosPermitidos);

    //Leer php://input
    try {
        $datos = json_decode(
            file_get_contents('php://input'),
            true, 512, JSON_THROW_ON_ERROR
        );
        validar_contacto($datos);
        echo json_encode(["ok"=> true, "nombre" => $datos["nombre"], "email" => $datos["email"]]);
    } catch (JsonException $e) {
        error_respuesta("JSON no válido", 400);
    }
?>