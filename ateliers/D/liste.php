<?php
include 'db.php';
$velos = db()->query('select * from velos')->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Velos</h1>
    <?php foreach($velos as $velo) { ?>
        <h3> <?php echo $velo['modele']. ", ". $velo['reference'] . ', ' . $velo['prix_jour']
         . "<button><a href = \"edit.php?id={$velo['id']}\">Modifier</a></button>" 
         . "<form method = \"post\" action = \"supprimer.php\"><input type=\"hidden\" value = \"" . $velo['id'] . 
         "\" name = \"id\"> <button type = submit><a>Delete</a></button></form>"
         ?> </h3>
    <?php } ?>
</body>
</html>
