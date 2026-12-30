<?php
    class formateur{
        private $id, $nom_prenom, $specialite, $direction, $entreprise;
        function __get($shamp){
            return $this->$shamp;
        }
        function __set($shamp, $value){
            $this->$shamp = $value;
        }
    }
?>