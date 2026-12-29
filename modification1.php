<html lang="ar" dir="rtl">
  <head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>modification de données en PHP :: partie 1</title>
  </head>
<body>
  <?php
    //connection au serveur:
    $cnx = mysqli_connect( "localhost", "root", "", "bd_arabe") ;
 
    $sql = "SELECT * FROM participant ORDER BY id" ;
 
    //exécution de la requête:
    $requete = mysqli_query( $cnx,$sql ) ;
 
    //affichage des données:
	echo("<table border=\"1\"style=\"width:100%\"><tr><td>n°</td><td>nom</td><td>prenom</td><td>adresse</td><td>operation</td>");
    while( $result = mysqli_fetch_object( $requete ) )
    {
      echo("<tr><td>".$result->id."</td><td>".$result->nom_prenom."</td><td>".$result->cin."</td><td>".$result->entreprise."</td><td><a href=\"modification2.php?idParticipant=".$result->id."\">modifier</a></td><td><a href=\"suprimer.php?idParticipant=".$result->id."\">suprimer</a></td></tr>\n"
       ) ;
    }

  ?>
   
</body>
</html>