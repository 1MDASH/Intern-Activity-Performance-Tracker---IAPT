<?php
require_once '../includes/auth.php';
check_role('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <!-- CSS is loaded via header.php -->
</head>
<body>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Manage Mentors</h5>
                <a href="mentors.php" class="btn btn-light">View</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Manage Interns</h5>
                <a href="interns.php" class="btn btn-light">View</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Assign Tasks</h5>
                <a href="tasks.php" class="btn btn-light">Assign</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">View Logs</h5>
                <a href="logs.php" class="btn btn-light">View</a>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
</body>
</html>
            <div class="card-body">
                <h5 class="card-title">View Logs</h5>
                <a href="logs.php" class="btn btn-light">View</a>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
</body>
</html>
