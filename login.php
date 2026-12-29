<html>
 <head>
 <meta charset="UTF-8">
</head>
<body>
 <?php
  $nom     = $_POST["username"] ;
  $passe = $_POST["password"] ;
  $cnx = mysqli_connect( "localhost", "root", "" ,"bd_arabe" ) ;

   $sql = "SELECT *
        FROM admin
        where nom='$nom' and pass='$passe'" ;
 
    //exécution de la requête:
    $requete = mysqli_query( $cnx,$sql ) ;

    if(mysqli_fetch_object( $requete ))
    {
    header("Location: menu.php");
    }
    else
    {

      echo("accés refuse");
     /* header("Location: login.php");*/
    }
 

?>
</body>
</html>
