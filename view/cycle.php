<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['login']) or !isset($_SESSION['mdps'])){
        $error = "Veuillez s'authentifier";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>
<form name="cycle_form" action="../controller/cycle.php" method="POST">
    <h4>رقم العملية </h4>
    <input type="text" name="num_act">

    <h4>االدورة التكوينية </h4>
    <input type="text" name="theme">
    
    <h4>تاريخ البداية</h4>
    <input type="date" name="date_deb">

    <h4>تاريخ النهاية</h4>
    <input type="date" name="date_fin">
    <br>
    <h4>مكون عددد1</h4>
    <select name="form_1" style="width:300px">
        <option value=null>إضافة مكون</option>
        <?php
            foreach ($listeFormateur as $formateur){ ?>
                <option value="<?= $formateur ?>"><?= $formateur ?></option>
        <?php } ?>
    </select>
    <br>
    <h4>مكون عددد2</h4>
    <select name="form_2" style="width:300px">
        <option value=null>إضافة مكون</option>
        <?php
            foreach ($listeFormateur as $formateur){ ?>
                <option value="<?= $formateur ?>"><?= $formateur ?></option>
        <?php } ?>
    </select>
    <br>
    <h4>مكون عددد3</h4>
    <select name="form_3" style="width:300px">
        <option value=null>إضافة مكون</option>
        <?php
            foreach ($listeFormateur as $formateur){ ?>
                <option value="<?= $formateur ?>"><?= $formateur ?></option>
        <?php } ?>
    </select>
    <br>
    <select name="num_salle">
        <option>1</option>
        <option>2</option>
        <option>3</option>
        <option>4</option>
        <option>5</option>
        <option>6</option>
        <option>7</option>
    </select>
    <br>
    <input type="submit" name="cycle_form" value="تسجيل">
</form>
<?php
    $title = "Ajouter un cycle";
    $contenu = ob_get_clean();
    $titre = "<h1><center>إضافة دورة تكوينية</center></h1>";
    include "layout.php";
?>