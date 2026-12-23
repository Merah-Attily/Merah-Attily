<!-Merah(20240497) - Layan(20240171) - Lana(20240136)->
<?php
    $host = 'localhost';
    $dbname = 'db';
    $user = 'root';
    $pass = '';

    try{
        $pdo=new PDO("mysql:host=$host;dbname=$dbname",$user, $pass);
    }catch(PDOException $e){
        die("Database connection failed: " . $e->getMessage());
    }
?>