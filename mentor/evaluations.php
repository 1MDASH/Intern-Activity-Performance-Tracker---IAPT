<?php
require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';

// Handle evaluation submission BEFORE header
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();
        
        $intern_id = isset($_POST['intern_id']) ? intval($_POST['intern_id']) : 0;
        $score = isset($_POST['score']) ? intval($_POST['score']) : 0;
        $star_rating = isset($_POST['star_rating']) ? intval($_POST['star_rating']) : 0;
        $comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';
        
        // Validate inputs
        if (!$intern_id || !$score || !$star_rating) {
            throw new Exception("Please fill all required fields");
        }
        
        if ($score < 1 || $score > 10) {
            throw new Exception("Score must be between 1-10");
        }
        
        if ($star_rating < 1 || $star_rating > 5) {
            throw new Exception("Rating must be between 1-5 stars");
        }
        
        // Verify intern belongs to this mentor
        $check = $pdo->prepare("SELECT COUNT(*) FROM interns WHERE id = ? AND mentor_id = ?");
        $check->execute([$intern_id, $mentor_id]);
        if ($check->fetchColumn() == 0) {
            throw new Exception("Invalid intern selection");
        }
        
        // Insert evaluation
        $stmt = $pdo->prepare("INSERT INTO evaluations (mentor_id, intern_id, score, star_rating, comments, eval_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$mentor_id, $intern_id, $score, $star_rating, $comments]);
        
        $message = "Evaluation submitted successfully!";
        $message_type = "success";
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = "danger";
    }
}

require_once '../includes/header.php';

// Get data for display
$mentor_id = $pdo->query("SELECT id FROM mentors WHERE user_id = {$_SESSION['user_id']}")->fetchColumn();

$interns = $pdo->prepare("SELECT id, name FROM interns WHERE mentor_id=? ORDER BY name");
$interns->execute([$mentor_id]);
$interns = $interns->fetchAll();

$evals = $pdo->prepare("SELECT e.*, i.name as intern_name FROM evaluations e JOIN interns i ON e.intern_id=i.id WHERE e.mentor_id=? ORDER BY e.eval_date DESC");
$evals->execute([$mentor_id]);
$evals = $evals->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Evaluate Interns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            cursor: pointer;
            font-size: 2rem;
            color: #ddd;
            transition: color 0.2s;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #ffd700;
        }
        .evaluation-form {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">🎯 Evaluate Interns</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Evaluation Form -->
        <div class="evaluation-form">
            <form method="post" id="evaluationForm">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Select Intern *</label>
                        <select class="form-select" name="intern_id" required>
                            <option value="">Choose intern...</option>
                            <?php foreach ($interns as $intern): ?>
                                <option value="<?= $intern['id'] ?>"><?= htmlspecialchars($intern['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Score (1-10) *</label>
                        <input type="number" class="form-control" name="score" min="1" max="10" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Comments</label>
                        <input type="text" class="form-control" name="comments" placeholder="Enter feedback...">
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-8">
                        <label class="form-label">Star Rating *</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="star_rating" value="5" required>
                            <label for="star5" title="5 stars">&#9733;</label>
                            <input type="radio" id="star4" name="star_rating" value="4">
                            <label for="star4" title="4 stars">&#9733;</label>
                            <input type="radio" id="star3" name="star_rating" value="3">
                            <label for="star3" title="3 stars">&#9733;</label>
                            <input type="radio" id="star2" name="star_rating" value="2">
                            <label for="star2" title="2 stars">&#9733;</label>
                            <input type="radio" id="star1" name="star_rating" value="1">
                            <label for="star1" title="1 star">&#9733;</label>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">
                            ➕ Submit Evaluation
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Evaluation History -->
        <?php if (count($evals) > 0): ?>
            <h4 class="mb-3">📊 Evaluation History</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Intern</th>
                            <th>Score</th>
                            <th>Stars</th>
                            <th>Comments</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evals as $eval): ?>
                            <tr>
                                <td><?= htmlspecialchars($eval['intern_name']) ?></td>
                                <td><span class="badge bg-primary"><?= $eval['score'] ?>/10</span></td>
                                <td>
                                    <?php
                                    $stars = intval($eval['star_rating'] ?? 0);
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo $i <= $stars ? '<span style="color:#ffd700;font-size:1.2em">&#9733;</span>' : '<span style="color:#ccc;font-size:1.2em">&#9733;</span>';
                                    }
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($eval['comments'] ?: 'No comments') ?></td>
                                <td><?= date('M j, Y', strtotime($eval['eval_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center text-muted">
                <p>No evaluations yet. Add your first evaluation above!</p>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="../pdf/print_report.php" class="btn btn-success" target="_blank">
                📄 Generate Report
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        document.getElementById('evaluationForm').addEventListener('submit', function(e) {
            const internSelect = this.querySelector('[name="intern_id"]');
            const scoreInput = this.querySelector('[name="score"]');
            const starRating = this.querySelector('[name="star_rating"]:checked');
            
            if (!internSelect.value || !scoreInput.value || !starRating) {
                e.preventDefault();
                alert('Please fill all required fields!');
                return false;
            }
        });
        
        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('alert-success')) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            });
        }, 3000);
    </script>
</body>
</html>
<table class="table table-bordered">
    <thead>
        <tr><th>Intern</th><th>Score</th><th>Stars</th><th>Comments</th><th>Date</th></tr>
    </thead>
    <tbody>
        <?php foreach ($evals as $eval): ?>
        <tr>
            <td><?= htmlspecialchars($eval['intern_name']) ?></td>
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
<a href="/pdf/print_report.php" class="btn btn-primary mt-2" target="_blank">View Report</a>
<?php require_once '../includes/footer.php'; ?>
