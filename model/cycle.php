<?php
    class cycle{
        private $id, $num_act, $theme, $date_deb, $date_fin, $for1, $for2, $for3, $num_salle;
        function __get($shamp){
            return $this->$shamp;
        }
        function __set($shamp, $value){
            $this->$shamp = $value;
        }
    }
?>