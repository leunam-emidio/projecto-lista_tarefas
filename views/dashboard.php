<?php
    
    require_once __DIR__ . '/../config/conn.php';
    require_once __DIR__ . '/../controllers/taskscontroller.php';
                    
    $controller = new TaskController();
    $tarefas = $controller->listTasks();
    
    $action = $_GET['action'] ?? '';

    switch ($action) {

        case 'store':
            $controller->store();
            break;

        case 'delete':
            #$id = null
            $controller->delete();
            break;

        case 'updateStatus':
            $controller->updateStatus();
            break;

        case 'updateDescription':
            $controller->updateDescription();
            break;
       
    }

   
    
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=di, initial-scale=1.0">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="../src/styles/dashboard.css">
</head>
<body>
    <div class="container">
        <h1>Tarefas</h1>

        <form action="./dashboard.php?action=store" autocomplete="on" method="POST" class="tarefa-form">
            <input type="text" name="description" placeholder="Digite a tarefa" required>
            <button type="submit" class="form-botao"><img src="../src/imgs/plus-solid.png" alt="plus" style="width: 15px;"></button>
        </form>

        <div class="tarefas">
            <?php foreach($tarefas as $tarefa): ?>
                <div class="tarefa">
                    <input 
                        type="checkbox" 
                        name="progresso" 
                        class="progresso <?= $tarefa['completed'] ? 'feito': '' ?>"
                        data-tarefa-id="<?= $tarefa['id']?>"
                        <?= $tarefa['completed'] ? 'checked': '' ?>    
                    >
                    <p class="tarefa-titulo">
                        <?= $tarefa['description'] ?>    
                    </p>
                    <div class="acao-tarefa">
                        <a class="botao-editar" class="acao-botao">
                            <img src="../src/imgs/pen-to-square-solid.png" alt="pen" style="width: 20px;">
                        </a>
                    
                        <a href="dashboard.php?action=delete&id=<?= $tarefa['id']?>" class="botao-eliminar acao-botao">
                            <img src="../src/imgs/trash-solid.png" alt="trash" style="width: 20px;">
                        </a>
                    </div>
                    <div>
                        <form action="dashboard.php?action=update" class="tarefa-form editar-form oculto">
                            <input type="text" class="oculto" name="id" value="<?= $tarefa['id']?>">
                            <input type="text" name="description" placeholder="Editar a tarefa" value="<?= $tarefa['description']?>" required>
                            <button type="submit" class="form-botao confimacao-botao"><img src="../src/imgs/check-solid.png" alt="plus" style="width: 15px;"></button>
                        </form>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <a href="../index.php?action=logout">Sair</a>
    <script src="../src/js/script.js"></script>
</body>
</html>