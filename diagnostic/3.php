<?php
$nom = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom =$_POST["nom"];
}
?>
<form method="POST">
    <input type="text" name="nom" value="<?php echo htmlspecialchars($nom); ?>">
    <button type="submit">Envoyer</button>
</form>
<?php
if($nom != ""){
    echo "Bonjour " . htmlspecialchars($nom);
}
?>