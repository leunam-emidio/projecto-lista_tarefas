<?php

require_once __DIR__ . '/../models/tasks.php';
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../../config/conn.php';
require_once __DIR__ . '/../controllers/authcontroller.php';
require_once __DIR__ . '/../controllers/taskscontroller.php';

global $conn;

// Total de usuários
    $controllerU = new AuthController($conn);
    $totalUsers = count($controllerU->getAllusers());

// Carregar dados necessários
$controllerT = new TaskController();
$tarefas = $controllerT->listTasks();

// Estatísticas
$totalTarefas = count($tarefas);
$tarefasCompletas = count(array_filter($tarefas, fn($t) => $t['completed'] == 1));
$tarefasPendentes = $totalTarefas - $tarefasCompletas;

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Lista de Tarefas</title>
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-tasks"></i>
                <span>TaskAdmin</span>
            </div>
            <nav class="nav-menu">
                <a href="#dashboard" class="nav-link active" data-section="dashboard">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#tarefas" class="nav-link" data-section="tarefas">
                    <i class="fas fa-list-check"></i>
                    <span>Tarefas</span>
                </a>
                <a href="#usuarios" class="nav-link" data-section="usuarios">
                    <i class="fas fa-users"></i>
                    <span>Usuários</span>
                </a>
                <a href="#configuracoes" class="nav-link" data-section="configuracoes">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../../index.php?action=logout" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sair</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="admin-header">
                <div class="header-title">
                    <h1>Painel Administrativo</h1>
                    <p>Bem-vindo ao seu dashboard de controle</p>
                </div>
                <div class="header-info">
                    <span class="date-time" id="dateTime"></span>
                </div>
            </header>

            <!-- Dashboard Section -->
            <section id="dashboard" class="section-content active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Total de Tarefas</h3>
                            <p class="stat-number"><?= $totalTarefas ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Tarefas Completas</h3>
                            <p class="stat-number"><?= $tarefasCompletas ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-hourglass-end"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Tarefas Pendentes</h3>
                            <p class="stat-number"><?= $tarefasPendentes ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Total de Usuários</h3>
                            <p class="stat-number"><?= $totalUsers ?></p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-charts">
                    <div class="chart-card">
                        <h2>Taxa de Conclusão</h2>
                        <div class="progress-ring">
                            <svg viewBox="0 0 120 120">
                                <circle cx="60" cy="60" r="54" class="progress-circle-bg"></circle>
                                <circle cx="60" cy="60" r="54" class="progress-circle" style="stroke-dashoffset: calc(339.29 * (1 - <?= $totalTarefas > 0 ? $tarefasCompletas / $totalTarefas : 0 ?>));"></circle>
                            </svg>
                            <div class="progress-text">
                                <span class="progress-percent"><?= $totalTarefas > 0 ? round(($tarefasCompletas / $totalTarefas) * 100) : 0 ?>%</span>
                            </div>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h2>Resumo Rápido</h2>
                        <div class="summary-list">
                            <div class="summary-item">
                                <span class="summary-label">Tarefas Criadas Hoje</span>
                                <span class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Taxa de Conclusão</span>
                                <span class="summary-value"><?= $totalTarefas > 0 ? round(($tarefasCompletas / $totalTarefas) * 100) : 0 ?>%</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Usuários Ativos</span>
                                <span class="summary-value"><?= $totalUsers ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tarefas Section -->
            <section id="tarefas" class="section-content">
                <div class="section-header">
                    <h2>Gerenciamento de Tarefas</h2>
                    <p>Visualize e gerencie todas as tarefas do sistema</p>
                </div>

                <div class="tarefas-list">
                    <?php if (count($tarefas) > 0): ?>
                        <?php foreach($tarefas as $tarefa): ?>
                            <div class="tarefa-item">
                                <div class="tarefa-info">
                                    <div class="tarefa-status <?= $tarefa['completed'] ? 'completa' : 'pendente' ?>">
                                        <i class="fas <?= $tarefa['completed'] ? 'fa-check' : 'fa-circle' ?>"></i>
                                    </div>
                                    <div class="tarefa-content">
                                        <p class="tarefa-descricao"><?= htmlspecialchars($tarefa['description']) ?></p>
                                        <span class="tarefa-id">ID: <?= $tarefa['id'] ?></span>
                                    </div>
                                </div>
                                <div class="tarefa-actions">
                                    <button class="btn-action btn-edit" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="dashboard.php?action=delete&id=<?= $tarefa['id'] ?>" class="btn-action btn-delete" title="Deletar">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Nenhuma tarefa encontrada</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Usuários Section -->
            <section id="usuarios" class="section-content">
                <div class="section-header">
                    <h2>Gerenciamento de Usuários</h2>
                    <p>Visualize e gerencie todos os usuários cadastrados</p>
                </div>

                <?php
                $allUsers = User::getallusers($conn);
                ?>

                <div class="usuarios-table">
                    <?php if (count($allUsers) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($allUsers as $user): ?>
                                    <tr>
                                        <td><span class="user-id">#<?= $user['id'] ?></span></td>
                                        <td><?= htmlspecialchars($user['name']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <button class="btn-action btn-view" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-action btn-delete" title="Deletar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            <p>Nenhum usuário encontrado</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Configurações Section -->
            <section id="configuracoes" class="section-content">
                <div class="section-header">
                    <h2>Configurações do Sistema</h2>
                    <p>Configure as preferências e comportamento do sistema</p>
                </div>

                <div class="config-panels">
                    <div class="config-panel">
                        <h3><i class="fas fa-shield-alt"></i> Segurança</h3>
                        <div class="config-item">
                            <label>Autenticação Obrigatória</label>
                            <div class="toggle-switch">
                                <input type="checkbox" id="auth-toggle" checked>
                                <span class="toggle-slider"></span>
                            </div>
                        </div>
                    </div>

                    <div class="config-panel">
                        <h3><i class="fas fa-bell"></i> Notificações</h3>
                        <div class="config-item">
                            <label>Notificações de Tarefas</label>
                            <div class="toggle-switch">
                                <input type="checkbox" id="notif-toggle" checked>
                                <span class="toggle-slider"></span>
                            </div>
                        </div>
                    </div>

                    <div class="config-panel">
                        <h3><i class="fas fa-palette"></i> Aparência</h3>
                        <div class="config-item">
                            <label>Tema Escuro</label>
                            <div class="toggle-switch">
                                <input type="checkbox" id="theme-toggle" checked>
                                <span class="toggle-slider"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-panel">
                    <h3><i class="fas fa-info-circle"></i> Informações do Sistema</h3>
                    <div class="info-content">
                        <p><strong>Versão:</strong> 1.0.0</p>
                        <p><strong>PHP:</strong> <?= phpversion() ?></p>
                        <p><strong>Banco de Dados:</strong> MySQL</p>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="../../js/admin.js"></script>
</body>
</html>