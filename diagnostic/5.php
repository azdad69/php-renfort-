<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $conn = mysqli_connect("localhost",
    "root", 
    "NewPassword123!",
    "velo_nador");
    if(!$conn){
        die("Erreur de connexion");
        }
$sql = "SELECT * FROM velos";
$result = mysqli_query($conn, $sql);
    ?>
    <table border="1">
        <tr>
            <th>Modéle</th>
            <th>Prix</th>
        </tr>
<?php
while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $row['modele']; ?></td>
        <td><?php echo $row['prix_jour']; ?></td>
    </tr>
    <?php
}
?>
    </table>
</body>
</html>
