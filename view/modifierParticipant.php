<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['login']) or !isset($_SESSION['mdps'])){
        $error = "Veuillez s'authentifier";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>

<?php
    $title = "Liste des participants";
    $contenu = ob_get_clean();
    $titre = "<h1><center>قائمة المشاركين</center></h1>";
    include "layout.php";
?>