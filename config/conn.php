<?php
    session_start();

    $hostname = 'localhost';
    $database = 'lista_tarefas';
    $port= 3307;
    $username = 'emidio';
    $pass = '123456';

    try{
        $pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database", $username, $pass);
    }catch(PDOException $e){
            echo "Erro: ".$e->getMessage();
    }
?>