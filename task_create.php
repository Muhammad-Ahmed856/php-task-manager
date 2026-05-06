<?php
// ============================================================
// task_create.php — Create New Task
// ============================================================

require 'auth.php';
require 'db.php';

requireLogin();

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
            $description = null; // Store null if no description given
        }

        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date, status)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([userId(), $title, $description, $dueDate, 'pending']);

        $_SESSION['success'] = "Task created successfully!";
        header("Location: tasks.php");
        exit();
    }
}

$pageTitle = "Create Task";
require 'header_layout.php';
?>


<!-- ============================================================
     CREATE TASK FORM
     ============================================================ -->
<div class="center-wrapper">
    <div class="center-card-medium">

        <!-- Back link above the card -->
        <a href="tasks.php" style="display: inline-flex; align-items: center; gap: 5px;
           color: var(--text-muted); font-size: 13px; margin-bottom: 14px; text-decoration: none;">
            <!-- inline-flex + align-items centers the icon with the text -->
            <i class="bi bi-arrow-left"></i> Back to Tasks
        </a>

        <div class="card">

            <!-- Teal header -->
            <div class="card-header card-header-teal">
                <i class="bi bi-plus-circle-fill"></i>
                Create New Task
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

                <form action="task_create.php" method="POST">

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
                            placeholder="e.g. Submit project report"
                            value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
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
                            placeholder="Add more details about this task..."
                        ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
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
                            value="<?php echo htmlspecialchars($_POST['due_date'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="btn-row" style="margin-top: 6px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Task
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
