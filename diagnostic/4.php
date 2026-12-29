<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST">
Prix :
<input type="text" name="prix">
<input type="submit" name="envoyer" value="Envoyer">
</form>    
<?php
if(isset($_POST['envoyer'])) {
    $prix =$_POST['prix'];
    if(ctype_digit($prix) && $prix >= 1000 && $prix <= 50000){
        echo "prix valide";
    }else{
        echo "Erreur : le prix doit étre un entier entre 1000 et 50000";
    }
}
?>
</body>
</html>