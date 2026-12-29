<?php
    include "db.php" ;
    if(isset($_GET['id'])){
        $sql = "SELECT modele, reference, prix_jour FROM velos WHERE ID = :id";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            'id' => $_GET['id']
        ]);
        $info = $stmt->fetchAll();
    }
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $inserted = $_POST;
        $sql = "update velos set modele = :modele, reference = :reference, prix_jour = :prix_jour where id = :id ";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            'id' => $_GET['id'],
            'modele' => $inserted['new_modele'],
            'reference' => $inserted['new_reference'],
            'prix_jour' => $inserted['new_prix']
        ]);
        header("Location: http://localhost/php-renfort/ateliers/d/liste.php");
    }
?>

<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body> 

    <?php if(isset($info[0]['modele'])) { ?>
    <h1>Modification Page</h1>
    <form action="" method = "post">
        <input type="text" name = "new_modele" placeholder = "Modele..." value = "<?php echo $info[0]['modele'] ?? ""; ?>"><br>
        <input type="text" name = "new_reference" placeholder = "Reference..." value = "<?php echo $info[0]['reference'] ?? ""; ?>"><br>
        <input type="text" name = "new_prix" placeholder = "Prix par jour.." value = "<?php echo $info[0]['prix_jour'] ?? ""; ?>"><br>
        <input type="submit">
    </form>
    <button><a href="liste.php">Home Page</a></button>
    <?php }else { ?>
        <h1>ELEMENT PAS TROUVER !</h1>
    <?php } ?>

    
 </body>
 </html>
