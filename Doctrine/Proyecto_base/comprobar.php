<?php
declare(strict_types=1);

use App\Entity\Equipo;
use App\Entity\EquipoBidireccional;
use App\Entity\Jugador;
use App\Entity\JugadorBidireccional;

$desdeNavegador = PHP_SAPI !== 'cli';
if ($desdeNavegador) {
    header('Content-Type: text/plain; charset=utf-8');
}

try {
    $em = require __DIR__ . '/bootstrap.php';

    foreach ([Equipo::class, Jugador::class, EquipoBidireccional::class, JugadorBidireccional::class] as $clase) {
        printf("%s: %d\n", (new ReflectionClass($clase))->getShortName(), $em->getRepository($clase)->count([]));
    }

    $jugador = $em->find(Jugador::class, 3);
    printf("%s · %s\n", $jugador?->getNombre() ?? 'Jugador 3 no encontrado', $jugador?->getEquipo()?->getNombre() ?? 'Sin equipo');
} catch (Throwable $error) {
    if ($desdeNavegador) {
        http_response_code(500);
        error_log((string) $error);
        echo 'No se pudo completar la comprobación. Revisa Composer, config.local.php y la conexión a MySQL Server.';
    } else {
        fwrite(STDERR, $error->getMessage() . PHP_EOL);
    }
    exit(1);
}
