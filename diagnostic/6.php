<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8mb4", 'root', '123456', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

}
catch(PDOException $e){
    error_log($e->getMessage());
    exit("an error has occured!");
}
$infos = $_POST;

$stmt = $pdo->query("select count(reference) as count from velos where reference = '{$infos['reference']}'");
if($stmt->fetchAll()[0]['count'] != 0 || $infos['modele'] == ''){
    echo "cette velo deja exists";
}
else{
    $sql = "INSERT INTO VELOS (MODELE, REFERENCE, PRIX_JOUR) VALUES (:modele, :reference, :prix_jour)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'modele' => $infos['modele'],
        'reference' => $infos['reference'],
        'prix_jour' => $infos['prix_jour']
    ]);
}
$stmt = $pdo->query('select * from velos');
$velos = $stmt -> fetchAll();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = "post">
        <input type="text" name = "modele" placeholder = "Entrez modele..."><br>
        <input type="text" name = "reference" placeholder = "Entrez reference..."><br>
        <input type="text" name = "prix_jour" placeholder = "Entrez prix..."><br>
        <input type="submit">
    </form>
        <h1>Velos</h1>
    <?php foreach($velos as $velo) { ?>
        <h3>Modele: <?php echo$velo['modele']; ?></h3> 
        <h4>Prix:<?php echo $velo['prix_jour']; ?></h4>
        <br>
    <?php } ?>
</body>
</html>