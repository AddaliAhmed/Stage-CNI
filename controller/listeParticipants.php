<?php
    require_once "../model/crud.php";
    $crud = new crud;
    $listeParticipants = $crud->listeParticipants();
    include '../view/listeParticipants.php';
?>