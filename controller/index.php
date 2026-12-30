<?php
    require_once "../model/crud.php";
    $crud = new crud;
    $login = htmlspecialchars($_POST['login']);
    $mdps = htmlspecialchars($_POST['mdps']);
    $admin = $crud->verifAdmin($login, $mdps);
    if ($admin){
        session_start();
        $_SESSION['login'] = $login;
        $_SESSION['mdps'] = $mdps;
        header('Location: ../view/menu.php');exit();
    }else{
        $error = "Verifier vos données";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>