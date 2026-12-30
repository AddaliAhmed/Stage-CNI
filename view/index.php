<?php
    ob_start();
?>
<form action="../controller/index.php" method="POST">       
    <label><b>إسم المستعمل</b></label>
    <input type="text" placeholder="Entrer le nom d'utilisateur" name="login" required>
    <?php if (isset($_GET['error'])){ echo '<p class="error">'.htmlspecialchars($_GET["error"]).'</p>'; }?>
    <label><b>كلمة العبور</b></label>
    <input type="password" placeholder="Entrer le mot de passe" name="mdps" required>
    <?php if (isset($_GET['error'])){ echo '<p class="error">'.htmlspecialchars($_GET["error"]).'</p>'; }?>
    <input type="submit" id='submit' value='تسجيل دخول' >
</form>
<?php
    $title = "Login";
    $contenu = ob_get_clean();
    $titre = "<h1><center>المتصرف في المنظومة </center></h1>";
    include "layout.php";
?>