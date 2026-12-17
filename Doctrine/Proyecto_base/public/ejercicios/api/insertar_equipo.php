<?php
    use App\Entity\Equipo;
    
    $em = require '../../../bootstrap.php';
    require '../api/_comun.php';

    header("Content-Type: application/json");
    $datos = json_decode(
        file_get_contents('php://input'),//Esto siempre es así, significa: coge los parametros del input enviado a php. Es un array
        true, 512, JSON_THROW_ON_ERROR
    );

    if($datos) {
        $nombre = $datos['nombre'];
        $fundacion = $datos['fundacion'];
        $socios = $datos['socios'];
        $ciudad = $datos['ciudad'];

        $equipo = new Equipo($nombre);
        $equipo->setFundacion($fundacion);
        $equipo->setSocios($socios);
        $equipo->setCiudad($ciudad);
        $em->persist($equipo);
        $em->flush();

        json_respuesta(['ok'=>true, 'id'=>$equipo->getId()]);
    } else {
        error_respuesta('Error al decodificar el json', 400);
    }
    


?>