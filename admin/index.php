<?php
include '../config/config.php'; // ✅ Include after session start
session_start(); // ✅ Ensure session starts before using $_SESSION

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';
$db = getDB();

// Fetch stats for the dashboard
$total_users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_properties = $db->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$pending_properties = $db->query("SELECT COUNT(*) FROM properties WHERE status = 'pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles for admin dashboard */
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            background-color: #15803d; 
            color: white;
            height: 100vh;
            position: fixed;
            width: 250px;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 15px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #22c55e;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <h2 class="text-xl font-bold px-4 mb-4"><?php echo SITE_NAME; ?> Admin</h2>

        <a href="../users/dashboard.php">Home</a>
        <a href="index.php">Dashboard</a>
        <a href="manage-users.php">Manage Users</a>
        <a href="manage-properties.php">Manage Properties</a>
        <a href="manage-inquiries.php" >Manage Inquiries</a>

        <a href="../auth/logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>
        <p class="text-gray-600 mb-4">Welcome, Admin! Oversee and manage the system from here.</p>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card">
                <h3 class="text-lg font-semibold">Total Users</h3>
                <p class="text-2xl text-green-600"><?php echo $total_users; ?></p>
            </div>
            <div class="card">
                <h3 class="text-lg font-semibold">Total Properties</h3>
                <p class="text-2xl text-green-600"><?php echo $total_properties; ?></p>
            </div>
            <div class="card">
                <h3 class="text-lg font-semibold">Pending Approvals</h3>
                <p class="text-2xl text-green-600"><?php echo $pending_properties; ?></p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-6">
            <a href="manage-users.php" class="btn btn-primary mr-2">Manage Users</a>
            <a href="manage-properties.php" class="btn btn-primary">Manage Properties</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
