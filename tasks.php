<?php
// ============================================================
// tasks.php — Task List Page
// ============================================================

require 'auth.php';
require 'db.php';

requireLogin();

// Today's date for comparing with task due dates
$today = date('Y-m-d');

// Read search values from the URL
$searchTitle   = "";
$searchDueDate = "";

if (isset($_GET['title'])) {
    $searchTitle = trim($_GET['title']);
}
if (isset($_GET['due_date'])) {
    $searchDueDate = trim($_GET['due_date']);
}

// ============================================================
// Build and run the correct database query
// ============================================================

if (isAdmin()) {

    // Admin sees ALL tasks
    if ($searchTitle != "" && $searchDueDate != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.title LIKE ? AND tasks.due_date = ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute(['%' . $searchTitle . '%', $searchDueDate]);

    } elseif ($searchTitle != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.title LIKE ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute(['%' . $searchTitle . '%']);

    } elseif ($searchDueDate != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.due_date = ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([$searchDueDate]);

    } else {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([]);
    }

} else {

    // Regular user sees only their own tasks
    $myId = userId();

    if ($searchTitle != "" && $searchDueDate != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.user_id = ? AND tasks.title LIKE ? AND tasks.due_date = ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([$myId, '%' . $searchTitle . '%', $searchDueDate]);

    } elseif ($searchTitle != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.user_id = ? AND tasks.title LIKE ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([$myId, '%' . $searchTitle . '%']);

    } elseif ($searchDueDate != "") {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.user_id = ? AND tasks.due_date = ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([$myId, $searchDueDate]);

    } else {
        $stmt = $pdo->prepare("SELECT tasks.*, users.name AS owner_name
                               FROM tasks JOIN users ON tasks.user_id = users.id
                               WHERE tasks.user_id = ?
                               ORDER BY tasks.created_at DESC");
        $stmt->execute([$myId]);
    }
}

$tasks = $stmt->fetchAll();

// Count tasks by status for the summary cards
$totalTasks     = count($tasks);
$completedCount = 0;
$pendingCount   = 0;
$overdueCount   = 0;

foreach ($tasks as $t) {
    // Count how many tasks are in each status group
    if ($t['status'] == 'completed') {
        $completedCount++;
    } elseif ($t['due_date'] < $today && $t['status'] == 'pending') {
        $overdueCount++;
    } else {
        $pendingCount++;
    }
}

$pageTitle = "My Tasks";
require 'header_layout.php';
?>


<!-- ============================================================
     PAGE HEADER
     ============================================================ -->
<div class="page-header">
    <div class="page-title">
        <i class="bi bi-kanban"></i>
        <?php if (isAdmin()): ?>
            All Tasks
            <span class="badge badge-yellow" style="font-size: 13px; margin-left: 4px;">
                Admin View
            </span>
        <?php else: ?>
            My Tasks
        <?php endif; ?>
    </div>
    <a href="task_create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Task
    </a>
</div>


<!-- ============================================================
     SUMMARY CARDS — Shows counts at a glance
     ============================================================ -->
<div style="display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap;">
<!-- display:flex puts the 3 cards side by side -->
<!-- flex-wrap:wrap makes them stack on small screens -->

    <!-- Total tasks card -->
    <div style="flex: 1; min-width: 150px; background: white; border-radius: 10px;
                padding: 18px 20px; box-shadow: var(--shadow); border: 1px solid var(--border);
                border-top: 4px solid var(--navy);">
        <!-- border-top adds a thick colored line at the top of the card -->
        <div style="font-size: 28px; font-weight: bold; color: var(--navy);">
            <?php echo $totalTasks; ?> <!-- Show total count -->
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            <i class="bi bi-list-check"></i> Total Tasks
        </div>
    </div>

    <!-- Pending tasks card -->
    <div style="flex: 1; min-width: 150px; background: white; border-radius: 10px;
                padding: 18px 20px; box-shadow: var(--shadow); border: 1px solid var(--border);
                border-top: 4px solid var(--yellow);">
        <div style="font-size: 28px; font-weight: bold; color: var(--yellow);">
            <?php echo $pendingCount; ?>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            <i class="bi bi-clock"></i> Pending
        </div>
    </div>

    <!-- Completed tasks card -->
    <div style="flex: 1; min-width: 150px; background: white; border-radius: 10px;
                padding: 18px 20px; box-shadow: var(--shadow); border: 1px solid var(--border);
                border-top: 4px solid var(--green);">
        <div style="font-size: 28px; font-weight: bold; color: var(--green);">
            <?php echo $completedCount; ?>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            <i class="bi bi-check-circle"></i> Completed
        </div>
    </div>

    <!-- Overdue tasks card -->
    <div style="flex: 1; min-width: 150px; background: white; border-radius: 10px;
                padding: 18px 20px; box-shadow: var(--shadow); border: 1px solid var(--border);
                border-top: 4px solid var(--red);">
        <div style="font-size: 28px; font-weight: bold; color: var(--red);">
            <?php echo $overdueCount; ?>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            <i class="bi bi-exclamation-circle"></i> Overdue
        </div>
    </div>

</div>
<!-- End Summary Cards -->


<!-- ============================================================
     SEARCH FORM
     ============================================================ -->
<div class="search-box">
    <form action="tasks.php" method="GET">

        <div class="search-row">

            <!-- Title search -->
            <div class="search-group">
                <label for="title">
                    <i class="bi bi-search" style="color: var(--teal);"></i>
                    Search by Title
                </label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    placeholder="e.g. Submit report..."
                    value="<?php echo htmlspecialchars($searchTitle); ?>"
                >
            </div>

            <!-- Due date search -->
            <div class="search-group">
                <label for="due_date">
                    <i class="bi bi-calendar2" style="color: var(--teal);"></i>
                    Search by Due Date
                </label>
                <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    value="<?php echo htmlspecialchars($searchDueDate); ?>"
                >
            </div>

            <!-- Buttons -->
            <div class="search-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                <a href="tasks.php" class="btn btn-outline">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
            </div>

        </div>

        <!-- Active filter hint -->
        <?php if ($searchTitle != "" || $searchDueDate != ""): ?>
            <div class="search-hint">
                <i class="bi bi-funnel-fill" style="color: var(--teal);"></i>
                Filtered:
                <?php if ($searchTitle != ""): ?>
                    Title contains <strong>"<?php echo htmlspecialchars($searchTitle); ?>"</strong>
                <?php endif; ?>
                <?php if ($searchDueDate != ""): ?>
                    &nbsp;| Due date:
                    <strong><?php echo date('M d, Y', strtotime($searchDueDate)); ?></strong>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </form>
</div>


<!-- ============================================================
     BADGE LEGEND
     ============================================================ -->
<div class="legend">
    <span class="badge badge-green">
        <i class="bi bi-check-circle-fill"></i> Completed
    </span>
    <span class="badge badge-yellow">
        <i class="bi bi-clock-fill"></i> Pending
    </span>
    <span class="badge badge-red">
        <i class="bi bi-exclamation-circle-fill"></i> Due Today
    </span>
    <span class="badge badge-dark">
        <i class="bi bi-x-circle-fill"></i> Not Completed (overdue)
    </span>
</div>


<!-- ============================================================
     EMPTY STATE
     ============================================================ -->
<?php if (count($tasks) == 0): ?>

    <div class="empty-state">
        <i class="bi bi-inbox empty-icon"></i>

        <?php if ($searchTitle != "" || $searchDueDate != ""): ?>
            <p>No tasks match your search filters.</p>
        <?php else: ?>
            <p>You have no tasks yet. Create your first one!</p>
        <?php endif; ?>

        <div class="empty-buttons">
            <?php if ($searchTitle != "" || $searchDueDate != ""): ?>
                <a href="tasks.php" class="btn btn-outline">
                    <i class="bi bi-x-circle"></i> Clear Search
                </a>
            <?php endif; ?>
            <a href="task_create.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Task
            </a>
        </div>
    </div>


<?php else: ?>


<!-- ============================================================
     TASKS TABLE
     ============================================================ -->
<div class="table-card">
    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <?php if (isAdmin()): ?>
                    <th>Owner</th>
                <?php endif; ?>
                <th class="text-center">Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php $rowNumber = 1; ?>

            <?php foreach ($tasks as $task): ?>

                <?php
                // Get this task's due date
                $dueDate = $task['due_date'];

                // Is the task overdue? Past due date AND still pending
                if ($dueDate < $today && $task['status'] == 'pending') {
                    $isOverdue = true;
                } else {
                    $isOverdue = false;
                }

                // Is the task due today AND still pending?
                if ($dueDate == $today && $task['status'] == 'pending') {
                    $isDueToday = true;
                } else {
                    $isDueToday = false;
                }

                // Row background color class
                if ($isOverdue) {
                    $rowClass = 'row-overdue';
                } elseif ($isDueToday) {
                    $rowClass = 'row-due-today';
                } else {
                    $rowClass = '';
                }

                // Strikethrough for completed tasks
                if ($task['status'] == 'completed') {
                    $titleClass = 'strikethrough';
                } else {
                    $titleClass = '';
                }

                // Format date: 2025-01-15 → Jan 15, 2025
                $formattedDate = date('M d, Y', strtotime($dueDate));

                // Toggle button style
                if ($task['status'] == 'pending') {
                    $toggleClass = 'btn-sm btn-sm-green';
                    $toggleIcon  = 'bi bi-check-lg';
                    $toggleTitle = 'Mark as Complete';
                } else {
                    $toggleClass = 'btn-sm btn-sm-grey';
                    $toggleIcon  = 'bi bi-arrow-counterclockwise';
                    $toggleTitle = 'Mark as Pending';
                }
                ?>

                <tr class="<?php echo $rowClass; ?>">

                    <!-- Row number -->
                    <td class="text-muted" style="font-size: 13px;">
                        <?php echo $rowNumber; ?>
                    </td>

                    <!-- Task title -->
                    <td style="font-weight: bold;" class="<?php echo $titleClass; ?>">
                        <?php echo htmlspecialchars($task['title']); ?>
                    </td>

                    <!-- Description -->
                    <td class="text-muted">
                        <?php
                        if ($task['description'] != "") {
                            echo htmlspecialchars($task['description']);
                        } else {
                            echo "<span style='color: var(--border);'>—</span>";
                            // Lighter dash color when no description
                        }
                        ?>
                    </td>

                    <!-- Due date -->
                    <td>
                        <i class="bi bi-calendar3 text-muted" style="font-size: 13px;"></i>
                        <span style="margin-left: 5px;"><?php echo $formattedDate; ?></span>
                    </td>

                    <!-- Status badge -->
                    <td>
                        <?php if ($task['status'] == 'completed'): ?>
                            <span class="badge badge-green">
                                <i class="bi bi-check-circle-fill"></i> Completed
                            </span>
                        <?php elseif ($isOverdue): ?>
                            <span class="badge badge-dark">
                                <i class="bi bi-x-circle-fill"></i> Not Completed
                            </span>
                        <?php elseif ($isDueToday): ?>
                            <span class="badge badge-red">
                                <i class="bi bi-exclamation-circle-fill"></i> Due Today
                            </span>
                        <?php else: ?>
                            <span class="badge badge-yellow">
                                <i class="bi bi-clock-fill"></i> Pending
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Owner — admins only -->
                    <?php if (isAdmin()): ?>
                        <td>
                            <i class="bi bi-person-circle text-muted" style="font-size: 13px;"></i>
                            <span style="margin-left: 4px;">
                                <?php echo htmlspecialchars($task['owner_name']); ?>
                            </span>
                        </td>
                    <?php endif; ?>

                    <!-- Action buttons -->
                    <td>
                        <div class="action-buttons">

                            <!-- Toggle status -->
                            <a
                                href="task_toggle.php?id=<?php echo $task['id']; ?>"
                                class="<?php echo $toggleClass; ?>"
                                title="<?php echo $toggleTitle; ?>"
                            >
                                <i class="<?php echo $toggleIcon; ?>"></i>
                            </a>

                            <!-- Edit -->
                            <a
                                href="task_edit.php?id=<?php echo $task['id']; ?>"
                                class="btn-sm btn-sm-blue"
                                title="Edit Task"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- Delete -->
                            <a
                                href="task_delete.php?id=<?php echo $task['id']; ?>"
                                class="btn-sm btn-sm-red"
                                title="Delete Task"
                                onclick="return confirm('Are you sure you want to delete this task?');"
                            >
                                <i class="bi bi-trash"></i>
                            </a>

                        </div>
                    </td>
                </tr>

                <?php $rowNumber++; ?>

            <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php endif; ?>

</div>
</div>
</body>
</html>
