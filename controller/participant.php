<?php
    require_once "../model/crud.php";
    require_once "../model/participant.php";
    $crud = new crud;
    if (isset($_POST['participant_form'])){
        $participant = new participant;
        $participant->__set("nom_prenom",htmlspecialchars($_POST["nom_prenom"]));
        $participant->__set("cin",htmlspecialchars($_POST["cin"]));
        $participant->__set("entreprise",htmlspecialchars($_POST["entreprise"]));
        $participant->__set("tel_fix",htmlspecialchars($_POST["tel_fix"]));
        $participant->__set("fax",htmlspecialchars($_POST["fax"]));
        $participant->__set("tel_port",htmlspecialchars($_POST["tel_port"]));
        $participant->__set("mail",htmlspecialchars($_POST["mail"]));
        $participant->__set("theme_part",htmlspecialchars($_POST["theme_part"]));
        $participant->__set("num_salle",htmlspecialchars($_POST["num_salle"]));
        $participant->__set("date_debut",htmlspecialchars($_POST["date_debut"]));

        $addParticipant = $crud->ajouterParticipant($participant);
        if ($addParticipant){
            echo "<h1>La participation a été enregistrée</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        } else{
            echo "<h1>L'enregistrement de votre participation a echoué</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        }
    } else{
        $listeTheme = $crud->listeTheme();
        include '../view/participant.php';
    }
?>
<!--
<form name= "import" action="importexcel.php" method="POST">
    <input type="submit" value="importer">
</form>
-->