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
    <title>To Do List</title>
    <link rel="shortcut icon" href="imgs/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="src/styles/index.css">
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
            <img src="#" alt="Logo">
          </div>
          <ul class="menu">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
          </ul>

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
              <h2>Be welcome</h2>
              <p id="destaque">A simple way to manage your tasks</p>
              <p></p>
              <button><a href="views/register.php">Register Now</a></button>
          </div>
          <div class="hero-image">
            <img src="#">
          </div>
        </section>
        </main>
    </div>
</body>
</html>
