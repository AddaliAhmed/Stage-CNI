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
  $cin     =  $_POST["cin"] ;
  $entreprise = $_POST["entreprise"] ;
  $tel_fix = $_POST["tel_fix"] ;

  $fax        = $_POST["fax"] ;
  
  $tel_port       = $_POST["tel_port"] ;
  $mail       = $_POST["mail"] ;

  $theme=$_POST["theme"] ;
  $num_salle=$_POST["num_salle"] ;
  $date_debut=$_POST["date_debut"] ;
  
  $sql = "INSERT  INTO participant (nom_prenom, cin,entreprise, tel_fix, fax, tel_port, mail, theme_part,num_salle,date_debut)
            VALUES ( '$nom_prenom', '$cin', '$entreprise', '$tel_fix', '$fax', '$tel_port','$mail','$theme','$num_salle','$date_debut') " ;
  
  $requete = mysqli_query($cnx,$sql ) or die( mysqli_error()) ;
if($requete)

    {
      echo("تم تسجيلك");
    }
  
else
    {
    echo("L'insertion à échouée") ;
    }

?>
<br>
<a href="index1.php">رجوع</a>
</html>                                                                                                                                                                                                      