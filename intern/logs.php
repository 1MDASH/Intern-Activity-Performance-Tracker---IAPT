<?php
require_once '../includes/auth.php';
check_role('intern');
require_once '../includes/db.php';
require_once '../includes/header.php';

$intern_id = $pdo->query("SELECT id FROM interns WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
// Handle log submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $log_date = $_POST['log_date'];
    $content = trim($_POST['content']);
    $repo_link = trim($_POST['repo_link']);
    $stmt = $pdo->prepare("INSERT INTO logs (intern_id, log_date, content, repo_link) VALUES (?, ?, ?, ?)");
    $stmt->execute([$intern_id, $log_date, $content, $repo_link]);
    echo '<div class="alert alert-success">Log submitted!</div>';
}
$logs = $pdo->prepare("SELECT * FROM logs WHERE intern_id=? ORDER BY log_date DESC");
$logs->execute([$intern_id]);
$logs = $logs->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #ff6a00 0%, #ee0979 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #ee0979; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff8f9; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(255,106,0,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #f1f1f1; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #ee0979 0%, #ff6a00 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>Submit Daily Log</h4>
<form method="post" class="mb-4">
    <div class="row mb-3">
        <div class="col-md-3">
            <label class="form-label">Date</label>
            <input class="form-control" name="log_date" type="date" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-9">
            <label class="form-label">What did you do today?</label>
            <input class="form-control" name="content" placeholder="Describe your daily activities..." required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-10">
            <label class="form-label">GitHub Repo Link</label>
            <input class="form-control" name="repo_link" type="url" placeholder="https://github.com/your-repo" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-info w-100" type="submit">Submit</button>
        </div>
    </div>
</form>
<table class="table table-bordered">
    <thead>
        <tr><th>Date</th><th>Log</th><th>GitHub Repo</th></tr>
    </thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= htmlspecialchars($log['log_date']) ?></td>
            <td><?= nl2br(htmlspecialchars($log['content'])) ?></td>
            <td>
                <?php if (!empty($log['repo_link'])): ?>
                    <a href="<?= htmlspecialchars($log['repo_link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        View Repo
                    </a>
                <?php else: ?>
                    <span class="text-muted">No repo link</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once '../includes/footer.php'; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
