<?php
require_once '../includes/auth.php';
check_role('mentor');
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'], $_POST['status'])) {
    $task_id = (int)$_POST['task_id'];
    $status = $_POST['status'] === 'completed' ? 'completed' : 'pending';
    
    // Get mentor ID
    $stmt = $pdo->prepare("SELECT id FROM mentors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $mentor_id = $stmt->fetchColumn();
    
    if (!$mentor_id) {
        echo json_encode(['success' => false, 'error' => 'Mentor not found']);
        exit;
    }
    
    // Verify this task belongs to an intern under this mentor
    $check = $pdo->prepare("SELECT COUNT(*) FROM tasks t JOIN interns i ON t.intern_id = i.id WHERE t.id = ? AND i.mentor_id = ?");
    $check->execute([$task_id, $mentor_id]);
    
    if ($check->fetchColumn() > 0) {
        $update = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $update->execute([$status, $task_id]);
        
        echo json_encode(['success' => true, 'status' => $status]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
