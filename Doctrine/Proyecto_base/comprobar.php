<?php
declare(strict_types=1);

try {
    $em = require __DIR__ . '/bootstrap.php';
    $datos = $em->getConnection()->fetchAssociative('SELECT DATABASE() AS esquema, VERSION() AS version_mysql');
    printf("Conexión Doctrine OK (%s)\n", $datos['esquema']);
    printf("Versión de MySQL Server: %s\n", $datos['version_mysql']);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
