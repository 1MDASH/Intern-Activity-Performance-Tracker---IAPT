<?php
require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get mentor information
$stmt = $pdo->prepare("SELECT * FROM mentors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$mentor = $stmt->fetch();

// Get mentor ID
$mentor_id = $mentor['id'];

// Get comprehensive statistics
$stats = [];

// Intern statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM interns WHERE mentor_id = ?");
$stmt->execute([$mentor_id]);
$stats['interns'] = $stmt->fetchColumn();

// Task statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ?");
$stmt->execute([$mentor_id]);
$stats['tasks'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? AND t.status = 'pending'");
$stmt->execute([$mentor_id]);
$stats['pending'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? AND t.status = 'completed'");
$stmt->execute([$mentor_id]);
$stats['completed'] = $stmt->fetchColumn();

// Log statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM logs l JOIN interns i ON l.intern_id = i.id WHERE i.mentor_id = ?");
$stmt->execute([$mentor_id]);
$stats['logs'] = $stmt->fetchColumn();

// Recent activity
$recent_logs = $pdo->prepare("SELECT l.*, i.name as intern_name FROM logs l JOIN interns i ON l.intern_id = i.id WHERE i.mentor_id = ? ORDER BY l.log_date DESC LIMIT 5");
$recent_logs->execute([$mentor_id]);
$recent_logs = $recent_logs->fetchAll();

$recent_tasks = $pdo->prepare("SELECT t.*, i.name as intern_name FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE i.mentor_id = ? ORDER BY t.task_date DESC LIMIT 5");
$recent_tasks->execute([$mentor_id]);
$recent_tasks = $recent_tasks->fetchAll();
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <h2>Welcome, <?= htmlspecialchars($mentor['name']) ?></h2>
            <p class="text-muted">Manage your internship program</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Interns</h5>
                    <h2><?= $stats['interns'] ?></h2>
                    <a href="interns.php" class="btn btn-light">View Interns</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Tasks</h5>
                    <h2><?= $stats['tasks'] ?></h2>
                    <a href="manage_tasks.php" class="btn btn-light">Manage Tasks</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pending Tasks</h5>
                    <h2><?= $stats['pending'] ?></h2>
                    <a href="manage_tasks.php" class="btn btn-light">View Tasks</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Logs</h5>
                    <h2><?= $stats['logs'] ?></h2>
                    <a href="logs.php" class="btn btn-light">View Logs</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="assign_task.php" class="btn btn-primary mb-2">➕ Assign New Task</a><br>
                    <a href="../pdf/print_report.php" class="btn btn-success mb-2">📊 View Report</a><br>
                    <a href="evaluations.php" class="btn btn-info">⭐ Evaluate Interns</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Activity</h5>
                </div>
                <div class="card-body">
                    <?php if (count($recent_tasks) > 0): ?>
                        <h6>Latest Tasks:</h6>
                        <?php foreach ($recent_tasks as $task): ?>
                            <div class="mb-2">
                                <strong><?= htmlspecialchars($task['intern_name']) ?>:</strong> 
                                <?= htmlspecialchars(substr($task['description'], 0, 30)) ?>...
                                <span class="badge badge-<?= $task['status'] === 'completed' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($task['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No recent activity</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
