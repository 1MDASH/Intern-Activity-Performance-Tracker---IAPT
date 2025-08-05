<?php
require_once '../includes/auth.php';
check_role('intern');
require_once '../includes/db.php';
require_once '../includes/header.php';

$intern_id = $pdo->query("SELECT id FROM interns WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
$tasks = $pdo->prepare("SELECT * FROM tasks WHERE intern_id=? ORDER BY task_date DESC");
$tasks->execute([$intern_id]);
$tasks = $tasks->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #ff6a00 0%, #ee0979 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #ee0979; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff8f9; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(255,106,0,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #f1f1f1; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #ee0979 0%, #ff6a00 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>Your Tasks</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Date</th><th>Description</th><th>Status</th></tr>
    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= htmlspecialchars($task['task_date']) ?></td>
            <td><?= htmlspecialchars($task['description']) ?></td>
            <td><?= htmlspecialchars($task['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once '../includes/footer.php'; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
