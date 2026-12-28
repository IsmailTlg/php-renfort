<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    foreach($_POST as $a => $b){
        echo $a . ": ". $b . "<br>";
    }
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
        <input type="text" name = "modele" placeholder = "Entrez modele..."><br>
        <input type="text" name = "reference" placeholder = "Entrez reference..."><br>
        <input type="text" name = "prix_jour" placeholder = "Entrez prix..."><br>
        <input type="submit">
    </form>
</body>
</html>