<?php
require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';



require_once '../includes/header.php';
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
</style>
<?php
$mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();

$logs = $pdo->prepare("SELECT l.*, i.name as intern_name FROM logs l JOIN interns i ON l.intern_id=i.id WHERE i.mentor_id=? ORDER BY l.log_date DESC");
$logs->execute([$mentor_id]);
$logs = $logs->fetchAll();
?>
<h4>Your Interns' Logs</h4>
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
