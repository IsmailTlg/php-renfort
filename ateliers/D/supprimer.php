<?php
include "db.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];

    $sql = "delete from velos where id = :id";
    $stmt = db()->prepare($sql);
    $stmt->execute([
        'id' => $id
    ]);
    header("Location: http://localhost/php-renfort/ateliers/d/liste.php");
}

?>