<?php
    session_start();
    if(!isset($_SESSION['tareas'])) {
        $_SESSION['tareas'] = [];
    }
?>