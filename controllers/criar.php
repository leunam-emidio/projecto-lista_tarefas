<?php
    require_once('../config/conn.php');

    $descricao = filter_input(INPUT_POST, 'descricao');
    if($descricao){
        $sql = $pdo->prepare("INSERT INTO tarefa (descricao) VALUES (:descricao)");
        $sql->bindValue(':descricao', $descricao);
        $sql->execute();

        header('Location: ../index.php');
        exit;
    }else{
        header('Location: ../index.php');
        exit;
    }