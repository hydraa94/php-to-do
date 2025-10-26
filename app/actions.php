<?php
require_once __DIR__.'/config.php';

//Fetch tasks
function getTasks($pdo){
    $stmt = $pdo->prepare("SELECT * FROM tasks ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Create new task
function createTask($pdo, $title){
    $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (:title)");
    $stmt->execute(["title" => $title]);
}

//Update task
function updateTask($pdo, $id, $title){
    $stmt = $pdo->prepare("UPDATE tasks SET title = :title WHERE id = :id");
    $stmt->execute(["title" => $title, "id" => $id]);
}

//Delete task
function deleteTask($pdo, $id){
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute(["id" => $id]);
}

?>