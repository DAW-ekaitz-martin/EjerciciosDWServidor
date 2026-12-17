<?php
    use App\Entity\Equipo;
    require_once '_comun';
    $em = require_once '../../../bootstrap.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = json_decode(file_get_contents('php://input'),//Esto siempre es así, significa: coge los parametros del input enviado a php.
        true, 512, JSON_THROW_ON_ERROR);
        $id = $datos['id'];
        $ciudad = $datos['ciudad'];

        $equipo = $em->find(Equipo::class, $id);
        if($equipo != null) {
            $equipo->setCiudad($ciudad);
            $em->persist($equipo);
            $em->flush();
            http_response_code(200);
            echo json_encode(['ok'=>true, 'codigo' => 200], JSON_UNESCAPED_UNICODE, JSON_THROW_ON_ERROR);
        }
        else {
            error_respuesta('No existe ningún equipo con este id en la base de datos', 404);
        }
    } else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $id = $_GET['id'] ?? 0;
        $equipo = $em->find(Equipo::class, $id);
        if($equipo != null) {
            echo json_encode(['ok' => true, 'equipo' => $equipo], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }
        else {
            error_respuesta('No existe ningún equipo con este id en la base de datos', 404);
        }
    }

?>

