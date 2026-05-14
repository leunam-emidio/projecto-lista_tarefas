<?php

    require_once __DIR__ . '/config/conn.php';
    require_once __DIR__ . '/controllers/authcontroller.php';

    $controller = new AuthController($conn);

    $action = $_GET['action'] ?? '';

    switch ($action) {

        case 'login':
            $controller->login();
            break;

        case 'register':
            $controller->register();
            break;

        case 'dashboard':
            $controller->dashboard();
            break;

        case 'logout':
            $controller->logout();
            break;

        case 'registerView':
            include "../views/register.php";
            break;

    }

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Master - Sua Lista de Tarefas</title>
    <link rel="shortcut icon" href="imgs/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="src/styles/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="header-title">
      <h1>TO DO LIST</h1>
      <p>Your personal task manager</p>
    </div>
    
    <div id="container">
        <header>
        <!-- NAVBAR (logo + menu) -->
        <nav class="navbar">
          <div class="logo">
            <i class="fas fa-check-double"></i> TaskMaster
          </div>

          <ul class="menu">
            <li><a href="views/login.php">Login</a></li>
            <li><a href="views/register.php" class="btn">Register</a></li>
          </ul>
        </nav>
        </header>
        
          <!-- CONTEÚDO PRINCIPAL -->
        <main>
        <section class="hero">
          <div class="hero-text">
              <h2>Bem-vindo!</h2>
              <p id="destaque">A maneira mais simples de organizar sua rotina.</p>
              <p>Gerencie suas tarefas diárias com eficiência e estilo em uma interface moderna e intuitiva.</p>
              <button><a href="views/register.php">Começar Agora</a></button>
          </div>
          <div class="hero-image">
            <i class="fas fa-tasks"></i>
          </div>
        </section>
        </main>
    </div>
</body>
</html>
