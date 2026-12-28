<?php
$info = $_POST;
echo "Bonjour {$info['nom']}"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = POST>
        <label for="nom">Nom:</label>
        <input type="text" name = "nom">
        <button type = "submit" >Submit</button>
    </form>
</body>
</html>