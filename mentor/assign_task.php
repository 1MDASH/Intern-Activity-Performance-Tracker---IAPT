<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';

// Handle task assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['intern_id'], $_POST['description'], $_POST['task_date'])) {
    // Clean output buffer to prevent headers already sent
    if (ob_get_level()) {
        ob_clean();
    }
    $intern_id = (int)$_POST['intern_id'];
    $description = trim($_POST['description']);
    $task_date = $_POST['task_date'];
    
    // Get mentor ID
    $stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $mentor_id = $stmt->fetchColumn();
    
    if ($mentor_id && !empty($description)) {
        // Verify this intern belongs to this mentor
        $check = $pdo->prepare("SELECT COUNT(*) FROM interns WHERE id = ? AND mentor_id = ?");
        $check->execute([$intern_id, $mentor_id]);
        
        if ($check->fetchColumn() > 0) {
            $stmt = $pdo->prepare("INSERT INTO tasks (intern_id, description, task_date, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$intern_id, $description, $task_date]);
            
            $_SESSION['message'] = "Task assigned successfully!";
            header("Location: assign_task.php");
            exit;
        } else {
            $_SESSION['error'] = "You can only assign tasks to your own interns.";
        }
    } else {
        $_SESSION['error'] = "Please fill in all required fields.";
    }
}

// Get mentor ID
$stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$mentor_id = $stmt->fetchColumn();

// Get interns under this mentor
$interns = $pdo->prepare("SELECT id, name, email FROM interns WHERE mentor_id = ? ORDER BY name");
$interns->execute([$mentor_id]);
$interns = $interns->fetchAll();

require_once '../includes/header.php';
?>

<style>
.form-container {
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 0 auto;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #374151;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 16px;
}
.form-group textarea {
    resize: vertical;
    min-height: 100px;
}
.btn-primary {
    background: #3b82f6;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    width: 100%;
}
.btn-primary:hover {
    background: #2563eb;
}
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
}
.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}
</style>

<h4>Assign Task to Intern</h4>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (count($interns) > 0): ?>
    <div class="form-container">
        <form method="post">
            <div class="form-group">
                <label for="intern_id">Select Intern:</label>
                <select name="intern_id" id="intern_id" required>
                    <option value="">-- Choose an intern --</option>
                    <?php foreach ($interns as $intern): ?>
                        <option value="<?= $intern['id'] ?>">
                            <?= htmlspecialchars($intern['name']) ?> (<?= htmlspecialchars($intern['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">Task Description:</label>
                <textarea name="description" id="description" required 
                          placeholder="Enter the task details here..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="task_date">Task Date:</label>
                <input type="date" name="task_date" id="task_date" required 
                       value="<?= date('Y-m-d') ?>">
            </div>
            
            <button type="submit" class="btn-primary">Assign Task</button>
        </form>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 40px; color: #666;">
        <h5>No Interns Found</h5>
        <p>You don't have any interns assigned to you yet.</p>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
