<?php 
function db(){
    $host = "localhost";
    $dbname = "velo_nador";
    $user = "root";
    $pass = '123456';
    $charset = "utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ];

    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

    try{
        $pdo = new PDO($dsn, $user, $pass, $options);
    }
    catch(PDOException $e){
        error_log("Errour". $e->getMessage());
        exit("an errour has occured !");
    }
    return $pdo;
}
