 <html>
 <head>
 <meta charset="UTF-8">
</head>
 <style>
input[type=text], select {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #45a049;
}

div {
  border-radius: 10px;
  background-color: #f2f2f2;
  padding: 20px;
}
</style>
<?php

  $cnx = mysqli_connect( "localhost", "root", "","bd_arabe") ;
  $nom_prenom     =  $_POST["nom_prenom"] ;
  $specialite     =  $_POST["specialite"] ;
  $direction     =  $_POST["direction"] ;
  $entreprise     = $_POST["entreprise"] ;

  $sql = "INSERT  INTO formateur (nom_prenom,specialite,direction,entreprise)
            VALUES ( '$nom_prenom', '$specialite', '$direction', '$entreprise') " ;
 
 
  $requete = mysqli_query($cnx,$sql ) or die( mysqli_error() ) ;
 

  if($requete)
  {
    echo("تمت العملية بنجاح ") ;
  }
  else
  {
    echo("L'insertion à échouée") ;
  }
?>
<br>
<a href="formateur.php">رجوع</a>
</html>                                                                                                                                                                                                      