<?php
    use App\Entity\Curso;
    $em = require_once '../bootstrap.php';

    $curso = new Curso('Cliente');
    $em->persist($curso);
    $em->flush();
?>