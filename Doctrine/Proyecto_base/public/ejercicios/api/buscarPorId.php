<?php
    use App\Entity\Equipo;
    $em = require '../../../bootstrap.php';
    require_once '_comun.php';
    
    if($_SERVER['REQUEST_METHOD'] === 'GET') {
        $idAbuscar = $_GET['id'] ?? 0;

        $equipo = $em->find(Equipo::class, (int)$idAbuscar);
        if($equipo === null) {
            error_respuesta('No existe un equipo con ese id', 404);
        }
        $datos = [
            'nombre' => $equipo->getNombre(),
            'fundacion' => $equipo->getFundacion(),
            'socios' => $equipo->getSocios(),
            'ciudad' => $equipo->getCiudad(),
        ];
        echo json_encode(['ok' => true, 'datos' => $datos],JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
    

?>