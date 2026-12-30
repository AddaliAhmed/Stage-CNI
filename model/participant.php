<?php
    class participant{
        private $id, $nom_prenom, $cin, $entreprise, $tel_fix, $tel_port, $mail, $theme_part, $num_salle, $date_debut;
        function __get($shamp){
            return $this->$shamp;
        }
        function __set($shamp, $value){
            $this->$shamp = $value;
        }
    }
?>