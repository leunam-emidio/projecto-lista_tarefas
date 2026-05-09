<?php
   require_once('models/tarefa.php');
   require_once('controllers/authcontroller.php');
    
   
    
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=di, initial-scale=1.0">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="src/styles/style.css">
</head>
<body>
    <div class="container">
        <h1>Tarefas</h1>

        <form action="actions/criar.php" method="POST" class="tarefa-form">
            <input type="text" name="descricao" placeholder="Digite a tarefa" required>
            <button type="submit" class="form-botao"><img src="src/imgs/plus-solid.png" alt="plus" style="width: 15px;"></button>
        </form>

        <div class="tarefas">
            <?php foreach($tarefas as $tarefa): ?>
                <div class="tarefa">
                    <input 
                        type="checkbox" 
                        name="progresso" 
                        class="progresso <?= $tarefa['estado'] ? 'feito': '' ?>"
                        data-tarefa-id="<?= $tarefa['id']?>"
                        <?= $tarefa['estado'] ? 'checked': '' ?>    
                    >
                    <p class="tarefa-titulo">
                        <?= $tarefa['descricao'] ?>    
                    </p>
                    <div class="acao-tarefa">
                        <a class="botao-editar" class="acao-botao">
                            <img src="src/imgs/pen-to-square-solid.png" alt="pen" style="width: 20px;">
                        </a>
                    
                        <a href="actions/deletar.php?id=<?= $tarefa['id']?>" class="botao-eliminar acao-botao">
                            <img src="src/imgs/trash-solid.png" alt="trash" style="width: 20px;">
                        </a>
                    </div>
                    <div>
                        <form action="actions/editar.php" class="tarefa-form editar-form oculto">
                            <input type="text" class="oculto" name="id" value="<?= $tarefa['id']?>">
                            <input type="text" name="descricao" placeholder="Editar a tarefa" value="<?= $tarefa['descricao']?>" required>
                            <button type="submit" class="form-botao confimacao-botao"><img src="src/imgs/check-solid.png" alt="plus" style="width: 15px;"></button>
                        </form>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <?=  '<a href="index.php?action=logout">Sair</a>'?>;
    <script src="src/js/script.js"></script>
</body>
</html>