<?php
// ============================================================
// task_toggle.php — Toggle Task Status
// Switches a task between 'pending' and 'completed'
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

// Only the owner or admin can toggle
if (isAdmin() == false && $task['user_id'] != userId()) {
    $_SESSION['error'] = "You are not allowed to change this task.";
    header("Location: tasks.php");
    exit();
}

// Flip the status
if ($task['status'] == 'pending') {
    $newStatus = 'completed';
} else {
    $newStatus = 'pending';
}

// Save the new status
$stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
$stmt->execute([$newStatus, $taskId]);

$_SESSION['success'] = "Task status updated!";
header("Location: tasks.php");
exit();
?>
