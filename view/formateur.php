<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['login']) or !isset($_SESSION['mdps'])){
        $error = "Veuillez s'authentifier";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>
<form action="../controller/formateur.php" method="post">
    <h4>الإسم و اللقب  </h4>
    <input type="text" name="nom_prenom">    
    <h4>الإختصاص </h4>
    <input type="text" name="specialite">
    <h4>مكان التعيين</h4>
    <input type="text" name="direction">
    <h4>المؤسسة</h4>
    <input type="text" name="entreprise">
    <input type="submit" value="تسجيل" name="formateur_form">
</form>
<?php
    $title = "Ajouter un formateur";
    $contenu = ob_get_clean();
    $titre = "<h1><center>إضافة مكون</center></h1>";
    include "layout.php";
?>