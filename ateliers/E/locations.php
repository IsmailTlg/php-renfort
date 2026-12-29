<?php
include "db.php";

$requet = "select l.client, l.date_debut, l.date_fin, l.prix_total, v.modele from locations as l inner join velos as v on l.velo_id = v.id";

$data = db()->query($requet)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php foreach($data as $element) { ?>
        <h3> Client: <?php echo $element['client']; ?>,
         ,date_debut: <?php echo $element['date_debut']; ?>
         ,date_fin: <?php echo $element['date_fin']; ?>
         ,prix_total: <?php echo $element['prix_total']; ?>
        
         ,Modele: <?php echo $element['modele']; ?> </h3>
    <?php } ?>
</body>
</html>