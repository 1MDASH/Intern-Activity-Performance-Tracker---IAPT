<?php
$role = $_SESSION['role'] ?? '';
// You can fetch profile photo from DB if needed
$profile_photo = '/assets/img/default-profile.png'; // Replace with actual path or DB value
?>
<aside class="sidebar">
    <div class="logo">IAPT</div>
    <nav>
        <?php if ($role == 'intern'): ?>
            <a href="/intern/dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">Dashboard</a>
            <a href="/intern/tasks.php">Tasks</a>
            <a href="/intern/feedback.php">Reports</a>
            <a href="/intern/logs.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'logs.php') !== false ? 'active' : '' ?>">Submit Log</a>
        <?php elseif ($role == 'mentor'): ?>
            <a href="/mentor/dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">Dashboard</a>
            <a href="/mentor/interns.php">Assigned Interns</a>
            <a href="/mentor/evaluations.php">Evaluate</a>
            <a href="/mentor/logs.php">Feedback</a>
        <?php elseif ($role == 'admin'): ?>
            <a href="/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">Dashboard</a>
            <a href="/admin/mentors.php">Manage Mentors</a>
            <a href="/admin/interns.php">Manage Interns</a>
            <a href="/admin/tasks.php">Assignments</a>
            <a href="/admin/logs.php">Reports</a>
        <?php endif; ?>
        
        <!-- Logout Button -->
        <div style="margin-top: auto; padding-top: 2rem;">
            <a href="/logout.php" style="display: flex; align-items: center; padding: 12px 20px; background: linear-gradient(45deg, #ff4757, #ff3742); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(255, 71, 87, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(255, 71, 87, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(255, 71, 87, 0.3)'">
                <span style="margin-right: 8px;">🚪</span>
                Logout
            </a>
        </div>
    </nav>
</aside>
