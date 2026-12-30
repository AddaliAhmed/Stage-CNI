<?php
    require_once "../model/crud.php";
    require_once "../model/formateur.php";
    $crud = new crud;
    if (isset($_POST['formateur_form'])){
        $formateur = new formateur;
        $formateur->__set("nom_prenom",htmlspecialchars($_POST["nom_prenom"]));
        $formateur->__set("specialite",htmlspecialchars($_POST["specialite"]));
        $formateur->__set("direction",htmlspecialchars($_POST["direction"]));
        $formateur->__set("entreprise",htmlspecialchars($_POST["entreprise"]));

        $addFormateur = $crud->ajouterFormateur($formateur);
        if ($addFormateur){
            echo "<h1>L'ajout est effectué</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        } else{
            echo "<h1>L'ajout a echoué</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        }
    } else{
        include '../view/formateur.php';
    }
?>