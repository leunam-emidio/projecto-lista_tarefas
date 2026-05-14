<?php

require_once __DIR__ . '/../../config/conn.php';
require_once __DIR__ . '/../models/tasks.php';

class TaskController {

    public function listTasks() {

        global $conn;

        return Task::getAll($conn);
    }

    public function store() {

        global $conn;

        $description = filter_input(INPUT_POST, 'description');

        if ($description) {

            Task::create($conn, $description);

            header('Location: ../views/dashboard.php');
            exit;

        } else {

            header('Location: ../views/dashboard.php');
            exit;
        }
    }

    
    public function delete() {

        global $conn;

        $id = filter_input(INPUT_GET, 'id');

        if ($id) {

            Task::delete($conn, $id);

            header('Location: ../views/dashboard.php');
            exit;

        } else {

            header('Location: ../views/dashboard.php');
            exit;
        }
    }

    
    public function updateStatus() {

        global $conn;

        $id = filter_input(INPUT_POST, 'id');
        $estado = filter_input(INPUT_POST, 'estado');

        if ($id && $estado) {

            Task::updateStatus($conn, $id, $estado);

            echo json_encode(['success' => true]);
            exit;

        } else {

            echo json_encode(['success' => false]);
            exit;
        }
    }

    
    public function updateDescription() {

        global $conn;

        $descricao = filter_input(INPUT_POST, 'descricao');
        $id = filter_input(INPUT_POST, 'id');

        if ($descricao && $id) {

            Task::updateDescription($conn, $id, $descricao);

            header('Location: ../views/dashboard.php');
            exit;

        } else {

            header('Location: ../views/dashboard.php');
            exit;
        }
    }
}
?>