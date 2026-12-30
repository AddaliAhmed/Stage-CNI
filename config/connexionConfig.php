<?php
    class config{
        private $connection;
        function __construct()//un objet PDO
        {
            $dsn = "mysql:host=localhost;dbname=bd_arabe;";
            $username = "root";
            $password = null;
            try{
                $this->connection = new PDO($dsn,$username,$password);
            }
            catch(PDOException $e){
                exit("Probleme de connection".$e->getMessage());
            }
        }
        function getConnection(){
            return $this->connection;
        }
    }
?>