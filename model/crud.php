<?php
    require_once "../config/connexionConfig.php";
    class crud{
        private $pdo;
        public function __construct()
        {
            $obj = new config();
            $this->pdo = $obj->getConnection();
        }
        function verifAdmin($nom, $mdps){
            $sql = "SELECT * FROM admin WHERE login = ? AND pass = ?";
            $res = $this->pdo->prepare($sql);
            $res->execute([$nom, $mdps]);
            return $res->fetch(PDO::FETCH_ASSOC);
        }
        function listeNomFormateur(){
            $sql = "SELECT nom_prenom FROM formateur";
            $res = $this->pdo->query($sql);
            $listeFormateur = $res->fetchAll(PDO::FETCH_COLUMN);
            return $listeFormateur;
        }
        function listeTheme(){
            $sql = "SELECT theme FROM cycle";
            $res = $this->pdo->query($sql);
            $listeTheme = $res->fetchAll(PDO::FETCH_COLUMN);
            return $listeTheme;
        }
        function ajouterCycle($cycle){
            $sql = "INSERT INTO cycle VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";
            $res = $this->pdo->prepare($sql);
            return $res->execute([
                $cycle->__get('num_act'),
                $cycle->__get('theme'),
                $cycle->__get('date_deb'),
                $cycle->__get('date_fin'),
                $cycle->__get('for1'),
                $cycle->__get('for2'),
                $cycle->__get('for3'),
                $cycle->__get('num_salle')]);
        }
        function ajouterFormateur($formateur){
            $sql = "INSERT INTO formateur values(NULL, ?, ?, ?)";
            $res = $this->pdo->prepare($sql);
            return $res->execute([
                $formateur->__get('nom_prenom'),
                $formateur->__get('specialite'),
                $formateur->__get('direction'),
                $formateur->__get('entreprise')]);
        }
        function ajouterParticipant($participant){
            $sql = "INSERT INTO participant values(NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $res = $this->pdo->prepare($sql);
            return $res->execute([
                $participant->__get('nom_prenom'),
                $participant->__get('cin'),
                $participant->__get('entreprise'),
                $participant->__get('tel_fix'),
                $participant->__get('fax'),
                $participant->__get('tel_port'),
                $participant->__get('mail'),
                $participant->__get('theme_part'),
                $participant->__get('num_salle'),
                $participant->__get('date_debut'),
            ]);
        }
        function listeParticipants(){
            $sql = "SELECT * FROM participant ORDER BY id" ;
            $res = $this->pdo->query($sql);
            $listeParticipants = $res->fetchAll(PDO::FETCH_NUM);
            return $listeParticipants;
        }
    }
?>