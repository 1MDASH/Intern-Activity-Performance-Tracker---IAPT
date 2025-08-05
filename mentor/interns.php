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
.badge {
    padding: 0.4rem 0.8rem;
    border-radius: 0.5rem;
    font-size: 0.8rem;
    font-weight: 600;
}
.badge-success {
    background: #dcfce7;
    color: #166534;
}
.badge-warning {
    background: #fef3c7;
    color: #92400e;
}
.badge-danger {
    background: #fee2e2;
    color: #991b1b;
}
.no-interns {
    text-align: center;
    padding: 3rem;
    color: #6b7280;
    font-style: italic;
}
</style>

<?php
$mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();

$interns = $pdo->prepare("SELECT i.* FROM interns i WHERE i.mentor_id = ? ORDER BY i.name ASC");
$interns->execute([$mentor_id]);
$interns = $interns->fetchAll();
?>

<h4>Your Assigned Interns</h4>

<?php if (count($interns) > 0): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Domain</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($interns as $intern): ?>
        <tr>
            <td><?= htmlspecialchars($intern['name']) ?></td>
            <td><?= htmlspecialchars($intern['email']) ?></td>
            <td><?= htmlspecialchars($intern['domain'] ?? 'Not Specified') ?></td>
            <td>
                <span class="badge badge-success">Active</span>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="margin-top: 2rem; padding: 1rem; background: #f8fafc; border-radius: 0.5rem; border-left: 4px solid #3b82f6;">
    <strong>Total Assigned Interns: <?= count($interns) ?></strong>
</div>

<?php else: ?>
<div class="no-interns">
    <h5>No Interns Assigned</h5>
    <p>You don't have any interns assigned to you yet.</p>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
