<?php
require_once '../includes/auth.php';
check_role('admin');
require_once '../includes/db.php';
require_once '../includes/header.php';

// Handle assign task
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = $_POST['intern_id'];
    $task_date = $_POST['task_date'];
    $description = trim($_POST['description']);
    $stmt = $pdo->prepare("INSERT INTO tasks (intern_id, task_date, description) VALUES (?, ?, ?)");
    $stmt->execute([$intern_id, $task_date, $description]);
    echo '<div class="alert alert-success">Task assigned!</div>';
}
$interns = $pdo->query("SELECT * FROM interns")->fetchAll();
$tasks = $pdo->query("SELECT t.*, i.name as intern_name FROM tasks t JOIN interns i ON t.intern_id=i.id ORDER BY t.task_date DESC")->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #232526 0%, #414345 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #5a4fff; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #f8f9fa; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(90,79,255,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #eaeaea; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #5a4fff 0%, #00c6ff 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>Assign Tasks</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Intern</th><th>Date</th><th>Description</th><th>Status</th></tr>
    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= htmlspecialchars($task['intern_name']) ?></td>
            <td><?= htmlspecialchars($task['task_date']) ?></td>
            <td><?= htmlspecialchars($task['description']) ?></td>
            <td><?= htmlspecialchars($task['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#assignTaskModal">Assign Task</button>
<!-- Modal -->
<div class="modal fade" id="assignTaskModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <div class="modal-header">
        <h5 class="modal-title">Assign Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <select class="form-control mb-2" name="intern_id" required>
            <option value="">Select Intern</option>
            <?php foreach ($interns as $intern): ?>
                <option value="<?= $intern['id'] ?>"><?= htmlspecialchars($intern['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input class="form-control mb-2" name="task_date" type="date" required>
        <textarea class="form-control mb-2" name="description" placeholder="Task Description" required></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-info" type="submit">Assign</button>
      </div>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
