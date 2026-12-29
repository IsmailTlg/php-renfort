<?php
include "db.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];

    $sql = "select count(*) as T from locations where velo_id = :id";
    $stmt = db()->prepare($sql);
    $stmt->execute([
        'id' => $id
    ]); 
    if($stmt->fetchAll()[0]['T'] == 0){
        $sql = "delete from velos where id = :id";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);
        header("Location: http://localhost/php-renfort/ateliers/d/liste.php");
    }
    else{
        echo "cette velo a des location! on peut pas supprimer.";
        ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button><a href="liste.php">Retour A l'accueil</a></button>
</body>
</html>
<?php }} ?>





