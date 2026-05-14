<?php
    
    require_once __DIR__ . '/../../config/conn.php';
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
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>Tarefas</h1>

        <form action="./dashboard.php?action=store" autocomplete="on" method="POST" class="tarefa-form">
            <input type="text" name="description" placeholder="Digite a tarefa" required>
            <button type="submit" class="form-botao" title="Adicionar Tarefa">
                <i class="fas fa-plus"></i>
            </button>
        </form>

        <div class="tarefas">
            <?php foreach($tarefas as $tarefa): ?>
                <div class="tarefa">
                    <div class="progresso">
                        <i class="<?= $tarefa['completed'] ? 'fas fa-check-circle' : 'far fa-circle' ?>" 
                           data-tarefa-id="<?= $tarefa['id'] ?>"></i>
                    </div>
                    
                    <p class="tarefa-titulo">
                        <?= $tarefa['description'] ?>    
                    </p>

                    <div class="acao-tarefa">
                        <a class="acao-botao botao-editar" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                    
                        <a href="dashboard.php?action=delete&id=<?= $tarefa['id']?>" class="acao-botao botao-excluir" title="Excluir">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>

                    <form action="dashboard.php?action=update" class="tarefa-form editar-form oculto">
                        <input type="hidden" name="id" value="<?= $tarefa['id']?>">
                        <input type="text" name="description" placeholder="Editar a tarefa" value="<?= $tarefa['description']?>" required>
                        <button type="submit" class="form-botao confimacao-botao">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                </div>
            <?php endforeach ?>
        </div>

        <div class="logout-container">
            <a href="../../index.php?action=logout" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </div>

    <script src="../../js/script.js"></script>
</body>
</html>