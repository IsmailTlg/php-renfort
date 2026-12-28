<?php
$host = 'localhost';
$username = 'root';
$pass = '123456';
$dbname = 'velo_nador';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];
try {
    $pdo = new PDO($dsn, $username, $pass, $options);
}
catch(PDOException $e){
    error_log($e -> getMessage());
    exit("an errour has occured");
}
$stmt = $pdo->query('SELECT modele, prix_jour from velos');
$velos = $stmt->fetchAll();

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
        <h3>Modele: <?php echo$velo['modele']; ?></h3> 
        <h4>Prix:<?php echo $velo['prix_jour']; ?></h4>
        <br>
    <?php } ?>
</body>
</html>
