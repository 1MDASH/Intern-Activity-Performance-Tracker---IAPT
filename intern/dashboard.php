<?php
require_once '../includes/auth.php';
check_role('intern');
require_once '../includes/header.php';
require_once '../includes/db.php';

// Fetch stats
$intern_id = $pdo->query("SELECT id FROM interns WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
$completed_tasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE intern_id=$intern_id AND status='Completed'")->fetchColumn();
$total_tasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE intern_id=$intern_id")->fetchColumn();
$performance_score = $pdo->query("SELECT AVG(score) FROM evaluations WHERE intern_id=$intern_id")->fetchColumn() ?: 0;
$days_remaining = 30; // Example, calculate from DB if needed

// Fetch tasks
$tasks = $pdo->prepare("SELECT * FROM tasks WHERE intern_id=? ORDER BY task_date DESC");
$tasks->execute([$intern_id]);
$tasks = $tasks->fetchAll();

// Fetch feedback
$evals = $pdo->prepare("SELECT * FROM evaluations WHERE intern_id=? ORDER BY eval_date DESC LIMIT 3");
$evals->execute([$intern_id]);
$evals = $evals->fetchAll();
?>
<div class="dashboard-title">Intern Dashboard</div>
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-title">Completed Tasks</div>
        <div class="stat-value"><?= $completed_tasks ?> / <?= $total_tasks ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Performance Score</div>
        <div class="stat-value"><?= round($performance_score,1) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Days Remaining</div>
        <div class="stat-value"><?= $days_remaining ?></div>
    </div>
</div>
<table class="task-list">
    <thead>
        <tr>
            <th>Date</th>
            <th>Description</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= htmlspecialchars($task['task_date']) ?></td>
            <td><?= htmlspecialchars($task['description']) ?></td>
            <td>
                <?php
                $status = strtolower(str_replace(' ', '', $task['status']));
                $status_class = 'notstarted';
                if ($status == 'completed') $status_class = 'completed';
                elseif ($status == 'inprogress') $status_class = 'inprogress';
                elseif ($status == 'pending') $status_class = 'pending';
                ?>
                <span class="status <?= $status_class ?>"><?= htmlspecialchars($task['status']) ?></span>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="feedback-section">
    <h4>Recent Feedback</h4>
    <?php foreach ($evals as $eval): ?>
        <div class="mb-2">
            <strong><?= htmlspecialchars($eval['comments']) ?></strong>
            <span class="status completed"><?= htmlspecialchars($eval['score']) ?>/10</span>
            <span class="text-muted"><?= htmlspecialchars($eval['eval_date']) ?></span>
        </div>
    <?php endforeach; ?>
</div>
<div class="performance-card">
    <h4>Performance Scorecard</h4>
    <div class="performance-score">
        <div class="score-block">Overall: <?= round($performance_score,1) ?></div>
        <div class="score-block">Quality: <?= round($performance_score,1) ?></div>
        <div class="score-block">Timeliness: <?= round($performance_score,1) ?></div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
</div>
<?php require_once '../includes/footer.php'; ?>
    <h4>Recent Feedback</h4>
    <?php foreach ($evals as $eval): ?>
        <div class="mb-2">
            <strong><?= htmlspecialchars($eval['comments']) ?></strong>
            <span class="status completed"><?= htmlspecialchars($eval['score']) ?>/10</span>
            <span class="text-muted"><?= htmlspecialchars($eval['eval_date']) ?></span>
        </div>
    <?php endforeach; ?>
</div>
<div class="performance-card">
    <h4>Performance Scorecard</h4>
    <div class="performance-score">
        <div class="score-block">Overall: <?= round($performance_score,1) ?></div>
        <div class="score-block">Quality: <?= round($performance_score,1) ?></div>
        <div class="score-block">Timeliness: <?= round($performance_score,1) ?></div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
</div>
<?php require_once '../includes/footer.php'; ?>
<style>
.dashboard-title {
    font-size: 2rem;
    font-weight: 700;
    color: #3b82f6;
    margin-bottom: 1.5rem;
    letter-spacing: 1px;
}
.stats-row {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}
.stat-card {
    background: linear-gradient(120deg, #e0e7ef 0%, #f4f6fb 100%);
    border-radius: 1.2rem;
    box-shadow: 0 2px 12px rgba(59,130,246,0.07);
    padding: 1.2rem 2rem;
    min-width: 160px;
    flex: 1;
    text-align: center;
}
.stat-title {
    font-size: 1.1rem;
    color: #64748b;
    margin-bottom: 0.5rem;
}
.stat-value {
    font-size: 2rem;
    font-weight: 600;
    color: #2563eb;
}
.task-list {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 2px 8px rgba(59,130,246,0.06);
}
.task-list th, .task-list td {
    padding: 14px 18px;
    text-align: left;
}
.task-list th {
    background: #e0e7ef;
    font-weight: 600;
    color: #222;
}
.task-list tr:nth-child(even) {
    background: #f1f5f9;
}
.status {
    display: inline-block;
    padding: 0.25em 0.9em;
    border-radius: 1em;
    font-size: 0.98em;
    font-weight: 500;
    color: #fff;
}
.status.completed { background: #22c55e; }
.status.inprogress { background: #f59e42; }
.status.pending { background: #3b82f6; }
.status.notstarted { background: #64748b; }
.feedback-section {
    background: #f8fafc;
    border-radius: 1rem;
    padding: 1.2rem 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 1px 6px rgba(59,130,246,0.04);
}
.performance-card {
    background: #fff;
    border-radius: 1rem;
    box-shadow: 0 2px 8px rgba(59,130,246,0.06);
    padding: 1.2rem 1.5rem;
    margin-bottom: 2rem;
}
.performance-score {
    display: flex;
    gap: 1.5rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}
.score-block {
    background: #e0e7ef;
    border-radius: 0.7rem;
    padding: 0.7rem 1.2rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2563eb;
    min-width: 120px;
    text-align: center;
}
@media (max-width: 900px) {
    .stats-row, .performance-score {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>
