<?php
    $prix = $_POST['prix'];
    $isValide = filter_var($prix, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => '50000']]);
    if($isValide){
        echo $prix;
    }
    else{
        echo "Errour, prix doit etre un nombre et entre 1000 et 50000";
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
        <input type="text" name = "prix" placeholder = "Entrez le prix...">
        <button type = "submit">Submit</button>
    </form>
</body>
</html>