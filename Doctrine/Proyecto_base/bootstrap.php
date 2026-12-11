<?php
declare(strict_types=1);

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_file($autoload)) {
    throw new RuntimeException('Ejecuta composer install en la carpeta del proyecto.');
}
require_once $autoload;

$archivo = __DIR__ . '/config.local.php';
if (!is_file($archivo)) {
    throw new RuntimeException('Copia config.example.php a config.local.php y revisa la conexión.');
}

$config = ORMSetup::createAttributeMetadataConfiguration([__DIR__ . '/src/Entity'], true);
$conexion = DriverManager::getConnection(require $archivo, $config);

return new EntityManager($conexion, $config);
