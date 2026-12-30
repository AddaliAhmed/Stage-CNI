<?php
    require_once "../model/crud.php";
    require_once "../model/cycle.php";
    $crud = new crud;
    if (isset($_POST['cycle_form'])){
        $cycle = new cycle;
        $cycle->__set("num_act",htmlspecialchars($_POST["num_act"]));
        $cycle->__set("theme",htmlspecialchars($_POST["theme"]));
        $cycle->__set("date_deb",$_POST["date_deb"]);
        $cycle->__set("date_fin",$_POST["date_fin"]);
        $cycle->__set("for1",$_POST["form_1"]);
        $cycle->__set("for2",$_POST["form_2"]);
        $cycle->__set("for3",$_POST["form_3"]);
        $cycle->__set("num_salle",$_POST["num_salle"]);
        $addCycle = $crud->ajouterCycle($cycle);
        if ($addCycle){
            echo "<h1>L'insertion est effectuée</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        } else {
            echo "<h1>L'insertion a echouée</h1><br><a href='../view/menu.php'><button>MENU</button></a>";
        }
    } else{
        $listeFormateur = $crud->listeNomFormateur();
        include '../view/cycle.php';
    }
?>