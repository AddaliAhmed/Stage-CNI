<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['login']) or !isset($_SESSION['mdps'])){
        $error = "Veuillez s'authentifier";
        header('Location: ../view/index.php?error='.urlencode($error));exit();
    }
?>
<table>
    <tr>
        <th>ID</th>
        <th>Nom et prénom</th>
        <th>CIN</th>
        <th>Adresse</th>
        <th colspan="2">Actions</th>
    </tr>
    <?php foreach ($listeParticipants as $participant){ ?>
            <tr>
                <td><?= $participant[0] ?></td>
                <td><?= $participant[1] ?></td>
                <td><?= $participant[2] ?></td>
                <td><?= $participant[3] ?></td>
                <td><a href="../controller/modifierParticipant.php?idP=<?= $participant[0] ?>">Modifier</a></td>
                <td><a href="../controller/supprimerParticipant.php">Supprimer</a></td>
            </tr>
    <?php } ?>
</table>
<?php
    $title = "Liste des participants";
    $contenu = ob_get_clean();
    $titre = "<h1><center>قائمة المشاركين</center></h1>";
    include "layout.php";
?>