<?php
    require_once('../config/conn.php');

    $id = filter_input(INPUT_POST, 'id');
    $estado = filter_input(INPUT_POST, 'estado');

    if($id && $estado){
        $sql = $pdo->prepare("UPDATE tarefa SET estado= :estado WHERE id= :id");
        $sql->bindValue(':estado', $estado);
        $sql->bindValue(':id', $id);
        $sql->execute();

        echo json_encode(['sucess' => true]);
        exit;
    }else{
        echo json_encode(['sucess' => false]);
        exit;
    }