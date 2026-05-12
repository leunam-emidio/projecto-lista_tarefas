<?php

class Task {

    public static function getAll($conn) {
        $stmt = $conn->prepare("SELECT * FROM tasks");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CRIAR TAREFA
    public static function create($conn, $description) {

        $stmt = $conn->prepare(
            "INSERT INTO tasks (description) VALUES (:description)"
        );

        $stmt->bindValue(':description', $description);
        $stmt->execute();
    }

    // DELETAR TAREFA
    public static function delete($conn, $id) {

        $stmt = $conn->prepare(
            "DELETE FROM tasks WHERE id = :id"
        );

        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    // ATUALIZAR ESTADO
    public static function updateStatus($conn, $id, $estado) {

        $stmt = $conn->prepare(
            "UPDATE tasks SET completed = :completed WHERE id = :id"
        );

        $stmt->bindValue(':completed', $estado);
        $stmt->bindValue(':id', $id);

        $stmt->execute();
    }

    // ATUALIZAR DESCRIÇÃO
    public static function updateDescription($conn, $id, $descricao) {

        $stmt = $conn->prepare(
            "UPDATE tasks SET description = :description WHERE id = :id"
        );

        $stmt->bindValue(':description', $descricao);
        $stmt->bindValue(':id', $id);

        $stmt->execute();
    }
}
?>