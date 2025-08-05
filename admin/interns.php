<?php
require_once '../includes/auth.php';
check_role('admin');
require_once '../includes/db.php';
require_once '../includes/header.php';

// Handle add intern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $domain = trim($_POST['domain']);
    $mentor_id = $_POST['mentor_id'];
    $username = trim($_POST['username']);
    $password = hash('sha256', $_POST['password']);
    // Create user
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'intern')");
    $stmt->execute([$username, $password]);
    $user_id = $pdo->lastInsertId();
    // Create intern
    $stmt = $pdo->prepare("INSERT INTO interns (user_id, name, email, mentor_id, domain) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $email, $mentor_id, $domain]);
    echo '<div class="alert alert-success">Intern added!</div>';
}
$mentors = $pdo->query("SELECT * FROM mentors")->fetchAll();
$interns = $pdo->query("SELECT i.*, u.username, m.name as mentor_name FROM interns i JOIN users u ON i.user_id=u.id LEFT JOIN mentors m ON i.mentor_id=m.id")->fetchAll();
?>
<style>
body { background: linear-gradient(135deg, #232526 0%, #414345 100%); font-family: Segoe UI, Roboto, Arial, sans-serif; margin: 0; }
h4 { color: #5a4fff; margin-bottom: 1.5rem; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; background: #f8f9fa; border-radius: 1rem; box-shadow: 0 2px 12px 0 rgba(90,79,255,0.07); margin-bottom: 2rem; }
.table th, .table td { padding: 1rem 1.2rem; text-align: left; border-bottom: 1px solid #eaeaea; font-size: 1rem; }
.table th { background: linear-gradient(90deg, #5a4fff 0%, #00c6ff 100%); color: #fff; font-weight: 600; border: none; }
</style>
<h4>Interns</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Name</th><th>Email</th><th>Domain</th><th>Mentor</th><th>Username</th></tr>
    </thead>
    <tbody>
        <?php foreach ($interns as $intern): ?>
        <tr>
            <td><?= htmlspecialchars($intern['name']) ?></td>
            <td><?= htmlspecialchars($intern['email']) ?></td>
            <td><?= htmlspecialchars($intern['domain']) ?></td>
            <td><?= htmlspecialchars($intern['mentor_name']) ?></td>
            <td><?= htmlspecialchars($intern['username']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addInternModal">Add Intern</button>
<!-- Modal -->
<div class="modal fade" id="addInternModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <div class="modal-header">
        <h5 class="modal-title">Add Intern</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="email" placeholder="Email" required>
        <input class="form-control mb-2" name="domain" placeholder="Domain" required>
        <select class="form-control mb-2" name="mentor_id" required>
            <option value="">Select Mentor</option>
            <?php foreach ($mentors as $mentor): ?>
                <option value="<?= $mentor['id'] ?>"><?= htmlspecialchars($mentor['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input class="form-control mb-2" name="username" placeholder="Username" required>
        <input class="form-control mb-2" name="password" placeholder="Password" type="password" required>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Add</button>
      </div>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
