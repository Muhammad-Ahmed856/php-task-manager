<?php
// ============================================================
// task_delete.php — Delete Task
// ============================================================

require 'auth.php';
require 'db.php';

requireLogin();

$taskId = $_GET['id'];

// Load the task
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$taskId]);
$task = $stmt->fetch();

// Task not found
if (!$task) {
    $_SESSION['error'] = "Task not found.";
    header("Location: tasks.php");
    exit();
}

// Only the owner or admin can delete
if (isAdmin() == false && $task['user_id'] != userId()) {
    $_SESSION['error'] = "You are not allowed to delete this task.";
    header("Location: tasks.php");
    exit();
}

// Delete the task
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$taskId]);

$_SESSION['success'] = "Task deleted successfully!";
header("Location: tasks.php");
exit();
?>
