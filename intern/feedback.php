<?php
require_once '../includes/auth.php';
check_role('intern');
require_once '../includes/db.php';
require_once '../includes/header.php';

$intern_id = $pdo->query("SELECT id FROM interns WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
$evals = $pdo->prepare("SELECT e.*, m.name as mentor_name FROM evaluations e JOIN mentors m ON e.mentor_id=m.id WHERE e.intern_id=? ORDER BY e.eval_date DESC");
$evals->execute([$intern_id]);
$evals = $evals->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #ff6a00 0%, #ee0979 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #ee0979; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff8f9; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(255,106,0,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #f1f1f1; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #e62c86ff 0%, #ff6a00 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>Mentor Feedback</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Mentor</th><th>Score</th><th>Stars</th><th>Comments</th><th>Date</th></tr>
    </thead>
    <tbody>
        <?php foreach ($evals as $eval): ?>
        <tr>
            <td><?= htmlspecialchars($eval['mentor_name']) ?></td>
            <td><?= htmlspecialchars($eval['score']) ?></td>
            <td>
                <?php
                $stars = intval($eval['star_rating'] ?? 0);
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= $stars ? '<span style="color:#ffd700;font-size:1.2em">&#9733;</span>' : '<span style="color:#e0e7ef;font-size:1.2em">&#9733;</span>';
                }
                ?>
            </td>
            <td><?= htmlspecialchars($eval['comments']) ?></td>
            <td><?= htmlspecialchars($eval['eval_date']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once '../includes/footer.php'; ?>
