<!DOCTYPE html>
<html lang="ar" dir="rtl>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <?php 
        include "navbar.php"; 
    ?>
    <div id="container" class="container">
        <?= $titre ?>
        <?= $contenu ?>
    </div>
</body>
</html>