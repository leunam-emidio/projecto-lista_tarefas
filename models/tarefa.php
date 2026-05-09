<?php
    require_once('config/conn.php');
    $tarefas = [];
    
    $sql = $pdo->query("SELECT * FROM tarefa ORDER BY id ASC");
    if($sql->rowCount() > 0){
        $tarefas = $sql->fetchAll(PDO::FETCH_ASSOC);
    }


?>