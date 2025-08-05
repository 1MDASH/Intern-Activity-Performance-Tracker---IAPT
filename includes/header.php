<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IAPT Dashboard</title>
    <?php
    $uri = $_SERVER['REQUEST_URI'];
    if (strpos($uri, '/admin/') !== false) {
        $css = '/assets/admin.css';
    } elseif (strpos($uri, '/mentor/') !== false) {
        $css = '/assets/mentor.css';
    } elseif (strpos($uri, '/intern/') !== false) {
        $css = '/assets/intern.css';
    } else {
        $css = '/assets/style.css';
    }
    ?>
    <link rel="stylesheet" href="<?= $css ?>">
    <style>
        body {
            background: #f4f6fb;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .main-content {
            margin-left: 240px;
            padding: 32px 40px;
            min-height: 100vh;
            background: #fff;
            border-radius: 24px 0 0 24px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }
        a {
            color: #3b82f6;
            text-decoration: none;
            transition: color 0.2s;
        }
        a:hover {
            color: #2563eb;
        }
        h1, h2, h3, h4, h5 {
            font-weight: 600;
            color: #1e293b;
            margin-top: 0;
        }
        button, .btn {
            background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(59,130,246,0.08);
            transition: background 0.2s, box-shadow 0.2s;
        }
        button:hover, .btn:hover {
            background: linear-gradient(90deg, #2563eb 0%, #0ea5e9 100%);
            box-shadow: 0 4px 16px rgba(59,130,246,0.12);
        }
        input, select, textarea {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 1rem;
            margin-bottom: 12px;
            background: #f9fafb;
            transition: border 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
            outline: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        th, td {
            padding: 14px 18px;
            text-align: left;
        }
        th {
            background: #e0e7ef;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f1f5f9;
        }
        .sidebar {
            background: linear-gradient(180deg, #3b82f6 0%, #06b6d4 100%);
            color: #fff;
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            padding: 32px 0 0 0;
            box-shadow: 2px 0 16px rgba(59,130,246,0.10);
            z-index: 100;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 14px 32px;
            border-radius: 0 24px 24px 0;
            margin-bottom: 6px;
            font-size: 1.08rem;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar .active {
            background: rgba(255,255,255,0.12);
        }
        @media (max-width: 900px) {
            .main-content {
                margin-left: 0;
                padding: 16px 8px;
                border-radius: 0;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                box-shadow: none;
                padding: 12px 0;
            }
        }
        .navbar {
            width: 100%;
            height: 60px;
            background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%);
            display: flex;
            align-items: center;
            padding: 0 32px;
            box-shadow: 0 2px 12px rgba(59,130,246,0.07);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 200;
        }
        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 2px;
        }
        @media (max-width: 900px) {
            .navbar {
                padding: 0 12px;
                height: 48px;
            }
            .navbar-title {
                font-size: 1.1rem;
            }
        }
        body {
            padding-top: 60px;
        }
        @media (max-width: 900px) {
            body {
                padding-top: 48px;
            }
        }
    </style>
</head>
<body>
<!-- Navbar Start -->
<nav class="navbar">
    <div class="navbar-logo">
        <img src="/IAPT Logo.png" alt="IAPT Logo" style="height:36px;vertical-align:middle;margin-right:10px;">
        <span class="navbar-title">IAPT</span>
    </div>
</nav>
<!-- Navbar End -->
<?php include __DIR__.'/sidebar.php'; ?>
<div class="main-content">