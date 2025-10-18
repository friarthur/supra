<?php 
$host = "localhost";
$user ="root";
$pass ="admin";
$data = 'supra';

try{
    $pdo = new PDO("mysql:host={$host}; dbname={$data};charset=utf8", $user, $pass);
    $pdo ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
}catch(PDOException $e){
    echo "tente novamente";
}