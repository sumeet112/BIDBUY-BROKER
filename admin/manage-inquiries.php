<?php
include '../config/config.php'; // Include first
session_start(); // Then start session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';
$db = getDB();

// Handle inquiry deletion
$message = "";
if (isset($_GET['delete'])) {
    $inquiry_id = (int) $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM inquiries WHERE inquiry_id = ?");
    $stmt->execute([$inquiry_id]);
    $message = "<p class='text-success'>Inquiry deleted successfully.</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; font-family: Arial, sans-serif; }
        .sidebar { background-color: #15803d; color: white; height: 100vh; position: fixed; width: 250px; padding-top: 20px; }
        .sidebar a { color: white; display: block; padding: 15px 20px; text-decoration: none; }
        .sidebar a:hover { background-color: #22c55e; }
        .main-content { margin-left: 250px; padding: 20px; }
        .table { background-color: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 class="text-xl font-bold px-4 mb-4"><?php echo SITE_NAME; ?> Admin</h2>
        <a href="../users/dashboard.php">Home</a>

        <a href="index.php">Dashboard</a>
        <a href="manage-users.php">Manage Users</a>
        <a href="manage-properties.php">Manage Properties</a>
        <a href="manage-inquiries.php">Manage Inquiries</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h1 class="text-2xl font-bold mb-4">Manage Inquiries</h1>

        <?php if (!empty($message)) echo $message; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Property ID</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $db->query("SELECT * FROM inquiries");
                $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($inquiries as $inquiry) {
                    echo "<tr>
                            <td>{$inquiry['inquiry_id']}</td>
                            <td>{$inquiry['user_id']}</td>
                            <td>{$inquiry['property_id']}</td>
                            <td>{$inquiry['message']}</td>
                            <td>{$inquiry['created_at']}</td>
                            <td><a href='manage-inquiries.php?delete={$inquiry['inquiry_id']}' 
                                   class='btn btn-sm btn-danger' 
                                   onclick='return confirmDelete();'>Delete</a></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this inquiry?");
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/boots