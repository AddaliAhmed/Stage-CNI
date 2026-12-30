<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['login']) or !isset($_SESSION['mdps'])){
        $error = "Veuillez s'authentifier";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>
<form action="../controller/participant.php" method="post">
    <h4>الإسم و اللقب  </h4>
    <input type="text" name="nom_prenom">
    <h4>بطاقة التعريف الوطنية</h4>
    <input type="text" name="cin">
    <h4>المؤسسة </h4>
    <input type="text" name="entreprise">
    <h4>الهاتف القار</h4>
    <input type="text" name="tel_fix">
    <h4>الفاكس</h4>
    <input type="text" name="fax">
    <h4>الهاتف الجوال</h4>
    <input type="text" name="tel_port">
    <h4> العنوان الإلكتروني</h4>
    <input type="text" name="mail">
    <h4>الدورة  التكوينية </h4> <br>
    <select name="theme" >
        <option value=null>الدورة التكوينية</option>
        <?php foreach ($listeTheme as $theme){ ?>
        <option value="<?= $theme ?>"><?= $theme ?></option>
        <?php } ?>
    </select>
    <br>
    <h4>قاعة عدد </h4>
    <br>
    <select name="num_salle">
        <option>عدد القاعة</option>
        <option>1</option>
        <option>2</option>
        <option>3</option>
        <option>4</option>
        <option>5</option>
        <option>6</option>
        <option>7</option>
    </select>
    <br>
    <h4>تاريخ بداية الدورة التكوينية</h4>
    <br>
    <input type="date" name="date_debut">
    <br>
    <input type="submit" value="تسجيل" name="participant_form">
</form>
<?php
    $title = "Fiche inscription";
    $contenu = ob_get_clean();
    $titre = "<h1><center>إضافة مشارك</center></h1>";
    include "layout.php";
?>