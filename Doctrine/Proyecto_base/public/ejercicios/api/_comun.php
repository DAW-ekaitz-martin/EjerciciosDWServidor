<?php
function json_respuesta(array $cuerpo, int $estado = 200): never
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($estado);
    echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
function error_respuesta(string $mensaje, int $estado): never
{
    json_respuesta(['ok' => false, 'error' => ['mensaje' => $mensaje]], $estado);
}
function entero(mixed $valor, int $minimo = 1): ?int
{
    if (!is_int($valor) && !is_string($valor)) return null;
    $n = filter_var($valor, FILTER_VALIDATE_INT);
    return $n !== false && $n >= $minimo && $n <= 2147483647 ? $n : null;
}