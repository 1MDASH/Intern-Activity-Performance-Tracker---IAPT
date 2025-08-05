<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';

// Handle task status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'], $_POST['status'])) {
    // Clean output buffer to prevent headers already sent
    if (ob_get_level()) {
        ob_clean();
    }
    $task_id = (int)$_POST['task_id'];
    $status = $_POST['status'] === 'completed' ? 'completed' : 'pending';
    
    // Get mentor ID
    $stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $mentor_id = $stmt->fetchColumn();
    
    if ($mentor_id) {
        // Verify this task belongs to an intern under this mentor
        $check = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE t.id = ? AND i.mentor_id = ?");
        $check->execute([$task_id, $mentor_id]);
        
        if ($check->fetchColumn() > 0) {
            $update = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
            $update->execute([$status, $task_id]);
            
            $_SESSION['message'] = "Task status updated successfully!";
            header("Location: manage_tasks.php");
            exit;
        }
    }
}

// Get mentor ID
$stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$mentor_id = $stmt->fetchColumn();

// Get tasks for interns under this mentor
$tasks = $pdo->prepare("SELECT t.*, i.name as intern_name FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? ORDER BY t.task_date DESC");
$tasks->execute([$mentor_id]);
$tasks = $tasks->fetchAll();

// Display success message
if (isset($_SESSION['message'])) {
    echo "<div style='padding: 10px; margin: 10px 0; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;'>
            {$_SESSION['message']}
          </div>";
    unset($_SESSION['message']);
}

?>

<style>
.task-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.task-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.task-intern {
    font-weight: bold;
    color: #3b82f6;
}
.task-date {
    color: #666;
    font-size: 0.9em;
}
.task-description {
    margin: 10px 0;
    line-height: 1.5;
}
.task-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8em;
    font-weight: bold;
}
.status-pending {
    background: #fef3c7;
    color: #92400e;
}
.status-completed {
    background: #dcfce7;
    color: #166534;
}
.btn-action {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9em;
    text-decoration: none;
    display: inline-block;
}
.btn-complete {
    background: #22c55e;
    color: white;
}
.btn-complete:hover {
    background: #16a34a;
}
.btn-pending {
    background: #f59e0b;
    color: white;
}
.btn-pending:hover {
    background: #d97706;
}
.no-tasks {
    text-align: center;
    padding: 40px;
    color: #666;
    font-style: italic;
}
</style>

<h4>Manage Intern Tasks</h4>

<?php if (count($tasks) > 0): ?>
    <?php foreach ($tasks as $task): ?>
        <div class="task-card">
            <div class="task-header">
                <div class="task-intern"><?= htmlspecialchars($task['intern_name']) ?></div>
                <div class="task-date"><?= htmlspecialchars($task['task_date']) ?></div>
            </div>
            <div class="task-description">
                <?= nl2br(htmlspecialchars($task['description'])) ?>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                <div>
                    <span class="task-status status-<?= $task['status'] ?>">
                        <?= ucfirst($task['status']) ?>
                    </span>
                </div>
                <div>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <?php if ($task['status'] === 'pending'): ?>
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn-action btn-complete" onclick="return confirm('Mark this task as completed?')">
                                Mark Completed
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="status" value="pending">
                            <button type="submit" class="btn-action btn-pending" onclick="return confirm('Mark this task as pending?')">
                                Mark Pending
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    
    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
        <strong>Summary:</strong><br>
        Total Tasks: <?= count($tasks) ?><br>
        Pending: <?= count(array_filter($tasks, fn($t) => $t['status'] === 'pending')) ?><br>
        Completed: <?= count(array_filter($tasks, fn($t) => $t['status'] === 'completed')) ?>
    </div>
<?php else: ?>
    <div class="no-tasks">
        <h5>No Tasks Found</h5>
        <p>No tasks have been assigned to your interns yet.</p>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
