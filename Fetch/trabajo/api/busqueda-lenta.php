<?php
    header('Content-Type: application/json; charset=utf-8');
    $alumnos = [
        ['id'=>1, 'nombre' =>"Ana López"],
        ['id'=>2, 'nombre' =>"Luis Pérez"],
        ['id'=>3, 'nombre' =>"Marta Gil"],
    ];
    $alumnosfiltrado = [];
    $param = trim($_GET["q"] ?? "");
    //Necesitaba tiempo suficiente para que me de tiempo a buscar 'an' antes de que la priemra peticion de 'lu' terminase, para ver que aunque 'lu' acabe antes, como la más actual es 'an' se conserve 'an'
    if ($param === 'an') {
        usleep(5200000);
    } elseif ($param === 'lu') {
        usleep(3200000);
    }
    foreach($alumnos as $alumno) {
        if(str_contains(mb_strtolower($alumno['nombre'], 'UTF-8'), mb_strtolower($param, 'UTF-8'))) {
            $alumnosfiltrado[] = $alumno;
        }
    }
    echo json_encode(['ok' => true, 'datos'=> $alumnosfiltrado],
    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
?>