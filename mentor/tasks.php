<?php
require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';
require_once '../includes/header.php';

// Handle task status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'], $_POST['status'])) {
    $task_id = (int)$_POST['task_id'];
    $status = $_POST['status'];
    $mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
    
    // Verify this task belongs to an intern under this mentor
    $check = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE t.id = ? AND i.mentor_id = ?");
    $check->execute([$task_id, $mentor_id]);
    
    if ($check->fetchColumn() > 0) {
        $update = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $update->execute([$status, $task_id]);
        
        // Redirect to avoid form resubmission
        header("Location: tasks.php");
        exit;
    }
}

$mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();

// Get tasks for interns under this mentor
$tasks = $pdo->prepare("SELECT t.*, i.name as intern_name FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? ORDER BY t.task_date DESC, t.id DESC");
$tasks->execute([$mentor_id]);
$tasks = $tasks->fetchAll();

?>

<style>
h4 {
    font-size: 1.5rem;
    color: #3b82f6;
    font-weight: 700;
    margin-bottom: 1.5rem;
}
.table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 2px 8px rgba(59,130,246,0.06);
}
.table th, .table td {
    padding: 14px 18px;
    text-align: left;
}
.table th {
    background: #e0e7ef;
    font-weight: 600;
    color: #222;
}
.table tr:nth-child(even) {
    background: #f1f5f9;
}
.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 0.5rem;
    font-size: 0.8rem;
    font-weight: 600;
}
.status-pending {
    background: #fef3c7;
    color: #92400e;
}
.status-completed {
    background: #dcfce7;
    color: #166534;
}
.btn-small {
    padding: 0.4rem 0.8rem;
    font-size: 0.8rem;
    border-radius: 0.3rem;
    border: none;
    cursor: pointer;
}
.btn-complete {
    background: #22c55e;
    color: white;
}
.btn-complete:hover {
    background: #16a34a;
}
.no-tasks {
    text-align: center;
    padding: 3rem;
    color: #6b7280;
    font-style: italic;
}
</style>

<h4>Intern Tasks Management</h4>

<?php if (count($tasks) > 0): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Intern</th>
            <th>Task Date</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= htmlspecialchars($task['intern_name']) ?></td>
            <td><?= htmlspecialchars($task['task_date']) ?></td>
            <td><?= nl2br(htmlspecialchars($task['description'])) ?></td>
            <td>
                <span class="status-badge status-<?= $task['status'] ?>">
                    <?= ucfirst($task['status']) ?>
                </span>
            </td>
            <td>
                <?php if ($task['status'] === 'pending'): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn-small btn-complete" 
                                onclick="return confirm('Mark this task as completed?')">
                            Mark Completed
                        </button>
                    </form>
                <?php else: ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <input type="hidden" name="status" value="pending">
                        <button type="submit" class="btn-small" 
                                onclick="return confirm('Mark this task as pending?')">
                            Mark Pending
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="margin-top: 2rem; padding: 1rem; background: #f8fafc; border-radius: 0.5rem; border-left: 4px solid #3b82f6;">
    <strong>Total Tasks: <?= count($tasks) ?></strong><br>
    <strong>Pending: <?= count(array_filter($tasks, fn($t) => $t['status'] === 'pending')) ?></strong><br>
    <strong>Completed: <?= count(array_filter($tasks, fn($t) => $t['status'] === 'completed')) ?></strong>
</div>

<?php else: ?>
<div class="no-tasks">
    <h5>No Tasks Found</h5>
    <p>No tasks have been assigned to your interns yet.</p>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
