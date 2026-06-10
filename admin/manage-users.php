<?php
include '../config/config.php'; // Include first
session_start(); // Then start session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';
$db = getDB();

// Handle user deletion
$message = "";
if (isset($_GET['delete'])) {
    $user_id = (int) $_GET['delete'];

    if ($user_id != $_SESSION['user_id']) { // Prevent self-deletion
        // Check if user has linked properties or inquiries
        $stmt = $db->prepare("SELECT COUNT(*) FROM properties WHERE created_by = ?");
        $stmt->execute([$user_id]);
        $propertyCount = $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM inquiries WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $inquiryCount = $stmt->fetchColumn();

        if ($propertyCount > 0 || $inquiryCount > 0) {
            $message = "<p class='text-danger'>Cannot delete user with active properties or inquiries.</p>";
        } else {
            $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $message = "<p class='text-success'>User deleted successfully.</p>";
        }
    } else {
        $message = "<p class='text-danger'>You cannot delete yourself.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles for admin pages */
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
        .table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
        <a href="manage-inquiries.php">Manage Inquiries</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="text-2xl font-bold mb-4">Manage Users</h1>

        <!-- Display Success/Error Message -->
        <?php if (!empty($message)) echo $message; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $db->query("SELECT * FROM users");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($users as $user) {
                    echo "<tr>
                            <td>{$user['user_id']}</td>
                            <td>{$user['username']}</td>
                            <td>{$user['email']}</td>
                            <td>{$user['role']}</td>
                            <td>" . 
                            ($user['user_id'] == $_SESSION['user_id'] 
                            ? "N/A" 
                            : "<a href='manage-users.php?delete={$user['user_id']}' 
                               class='btn btn-sm btn-danger' 
                               onclick='return confirmDelete();'>Delete</a>") 
                            . "</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Confirmation Popup -->
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this user?");
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
