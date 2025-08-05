<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get mentor ID
$stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$mentor_id = $stmt->fetchColumn();

if (!$mentor_id) {
    die('Mentor not found.');
}

// Get data for report
$logs = $pdo->prepare("SELECT l.*, i.name as intern_name FROM logs l JOIN interns i ON l.intern_id = i.id WHERE i.mentor_id = ? ORDER BY l.log_date DESC");
$logs->execute([$mentor_id]);
$logs = $logs->fetchAll();

$tasks = $pdo->prepare("SELECT t.*, i.name as intern_name FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? ORDER BY t.task_date DESC");
$tasks->execute([$mentor_id]);
$tasks = $tasks->fetchAll();
?>

<style>
@media print {
    .no-print { display: none !important; }
    body { margin: 0; }
    .section { page-break-inside: avoid; }
}
.print-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #3b82f6;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    z-index: 1000;
}
.print-btn:hover {
    background: #2563eb;
}
</style>

<button class="print-btn no-print" onclick="window.print()">🖨️ Print Report</button>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Intern Performance Report</h3>
                    <p class="mb-0">Generated on: <?= date('Y-m-d H:i:s') ?></p>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h4><?= count($logs) ?></h4>
                                    <p class="mb-0">Total Logs</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h4><?= count($tasks) ?></h4>
                                    <p class="mb-0">Total Tasks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h4><?= count(array_filter($tasks, fn($t) => $t['status'] === 'pending')) ?></h4>
                                    <p class="mb-0">Pending Tasks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h4><?= count(array_filter($tasks, fn($t) => $t['status'] === 'completed')) ?></h4>
                                    <p class="mb-0">Completed Tasks</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <h4>Recent Logs</h4>
                        <?php if (count($logs) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Intern</th>
                                            <th>Date</th>
                                            <th>Content</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($log['intern_name']) ?></td>
                                                <td><?= htmlspecialchars($log['log_date']) ?></td>
                                                <td><?= nl2br(htmlspecialchars($log['content'])) ?></td>
                                                <td><?= $log['rating'] ? $log['rating'] . '/5' : 'Not rated' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No logs found.</p>
                        <?php endif; ?>
                    </div>

                    <div class="section">
                        <h4>Task Status</h4>
                        <?php if (count($tasks) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Intern</th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tasks as $task): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($task['intern_name']) ?></td>
                                                <td><?= htmlspecialchars($task['task_date']) ?></td>
                                                <td><?= nl2br(htmlspecialchars($task['description'])) ?></td>
                                                <td>
                                                    <span class="badge badge-<?= $task['status'] === 'completed' ? 'success' : 'warning' ?>">
                                                        <?= ucfirst($task['status']) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No tasks found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
