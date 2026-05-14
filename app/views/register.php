<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Task Manager</title>
    <link rel="stylesheet" href="../../css//register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <h1>Criar Conta</h1>
        <p>Junte-se a nós e comece a organizar suas tarefas!</p>

        <form action="../../index.php?action=register" method="POST">
            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i></label>
                <input type="text" id="name" name="name" placeholder="Seu nome completo" required>
            </div>

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i></label>
                <input type="email" id="email" name="email" placeholder="Seu e-mail" required>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i></label>
                <input type="password" id="password" name="password" placeholder="Crie uma senha" required>
            </div>

            <button type="submit" class="submit-btn">Registrar</button>
        </form>

        <p class="auth-link">
            Já tem uma conta? <a href="login.php">Faça login aqui</a>
        </p>
    </div>
    <?php
        if (isset($_GET['error'])) {
            echo "
            <script>
                alert('Cadastro realizado com sucesso!');
                window.location.href = 'register.php';
            </script>
            ";
        }
        
    ?>
</body>
</html>