<?php
require_once '../includes/auth.php';
check_role('admin');
require_once '../includes/db.php';
require_once '../includes/header.php';
?>

<?php

$logs = $pdo->query("SELECT l.*, i.name as intern_name FROM logs l JOIN interns i ON l.intern_id=i.id ORDER BY l.log_date DESC")->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #232526 0%, #414345 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #5a4fff; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #f8f9fa; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(90,79,255,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #eaeaea; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #5a4fff 0%, #00c6ff 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>All Intern Logs</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Intern</th><th>Date</th><th>Log</th><th>GitHub Repo</th></tr>
    </thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= htmlspecialchars($log['intern_name']) ?></td>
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
