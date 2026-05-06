<?php
// ============================================================
// task_edit.php — Edit Task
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

// Only the owner or admin can edit
if (isAdmin() == false && $task['user_id'] != userId()) {
    $_SESSION['error'] = "You are not allowed to edit this task.";
    header("Location: tasks.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $dueDate     = trim($_POST['due_date']);

    // Validate title
    if ($title == "") {
        $errors[] = "Please enter a task title.";
    } elseif (strlen($title) > 255) {
        $errors[] = "Title is too long. Maximum 255 characters.";
    }

    // Validate due date
    if ($dueDate == "") {
        $errors[] = "Please select a due date.";
    }

    // Save if no errors
    if (count($errors) == 0) {

        if ($description == "") {
            $description = null;
        }

        $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ? WHERE id = ?");
        $stmt->execute([$title, $description, $dueDate, $taskId]);

        $_SESSION['success'] = "Task updated successfully!";
        header("Location: tasks.php");
        exit();
    }
}

// Pre-fill form values
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fillTitle       = $_POST['title'];
    $fillDescription = $_POST['description'];
    $fillDueDate     = $_POST['due_date'];
} else {
    $fillTitle       = $task['title'];
    $fillDescription = $task['description'];
    $fillDueDate     = $task['due_date'];
}

$pageTitle = "Edit Task";
require 'header_layout.php';
?>


<!-- ============================================================
     EDIT TASK FORM
     ============================================================ -->
<div class="center-wrapper">
    <div class="center-card-medium">

        <!-- Back link -->
        <a href="tasks.php" style="display: inline-flex; align-items: center; gap: 5px;
           color: var(--text-muted); font-size: 13px; margin-bottom: 14px; text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Back to Tasks
        </a>

        <div class="card">

            <!-- Amber header for edit pages -->
            <div class="card-header card-header-amber">
                <i class="bi bi-pencil-fill"></i>
                Edit Task
            </div>

            <div class="card-body">

                <!-- Show errors -->
                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-error">
                        <div>
                            <?php foreach ($errors as $err): ?>
                                <div style="margin-bottom: 4px;">
                                    <i class="bi bi-x-circle-fill"></i>
                                    <?php echo $err; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Edit form -->
                <form action="task_edit.php?id=<?php echo $taskId; ?>" method="POST">

                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">
                            <i class="bi bi-pencil-square" style="color: var(--teal);"></i>
                            Task Title
                            <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="<?php echo htmlspecialchars($fillTitle); ?>"
                            required
                        >
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">
                            <i class="bi bi-text-left" style="color: var(--teal);"></i>
                            Description
                            <span class="optional-hint">(optional)</span>
                        </label>
                        <textarea
                            name="description"
                            id="description"
                        ><?php echo htmlspecialchars($fillDescription); ?></textarea>
                    </div>

                    <!-- Due date -->
                    <div class="form-group">
                        <label for="due_date">
                            <i class="bi bi-calendar2-event" style="color: var(--teal);"></i>
                            Due Date
                            <span class="required">*</span>
                        </label>
                        <input
                            type="date"
                            name="due_date"
                            id="due_date"
                            value="<?php echo htmlspecialchars($fillDueDate); ?>"
                            required
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="btn-row" style="margin-top: 6px;">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Task
                        </button>
                        <a href="tasks.php" class="btn btn-outline">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

</div>
</div>
</body>
</html>
