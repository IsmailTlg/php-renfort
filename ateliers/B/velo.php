<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    echo 'Errours: '. count(validerVelo($_POST)) . '<br>';
    $infos = $_POST;
    foreach($infos as $a => $b){
        echo $a . ": ". $b . "<br>";
    }
}
function validerVelo($data){
    $errors = [];
    if(strlen($data['modele']) < 2 || strlen($data['modele']) > 40){
        $errors['modele'] = 'nombre des caracteres doit etre entre 2 et 40!';
    }
    $firstPart = substr($data['reference'], 0, 4);
    $secondPart = substr($data['reference'], 4);
    if($firstPart !== "VEL-" || $secondPart < 0 || $secondPart > 999 || strlen($secondPart) != 3){
        $errors['reference'] = 'format de reference Errour, suivre la form "VEL-XXX"';
    }
    $isValide = filter_var($data['prix_jour'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1000,
        'max_range' => 50000]
    ]);
    if(!$isValide){
        $errors['prix_jour'] = 'prix doit etre entre 1000 et 50000';
    }
    return $errors;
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
    <form action="" method = "post">
        <input type="text" name = "modele" placeholder = "Entrez modele..." value = "<?php echo $_POST['modele'];?>"><br>
        <input type="text" name = "reference" placeholder = "Entrez reference..." value = "<?php echo $_POST['reference'];?>"><br>
        <input type="text" name = "prix_jour" placeholder = "Entrez prix..." value = "<?php echo $_POST['prix_jour'];?>"><br>
        <input type="submit">
    </form>
    <ul>
        <!-- //B 4  est verifier !  -->
        <?php foreach(validerVelo($_POST) as $error) { ?>
            <li><?php echo $error; ?></li>
        <?php } ?>
    </ul>
</body>
</html>
