<?php
include '../config/config.php'; // Include first
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';
$db = getDB();

// Handle property status updates
if (isset($_GET['approve'])) {
    $property_id = $_GET['approve'];
    $stmt = $db->prepare("UPDATE properties SET status = 'approved' WHERE property_id = ?");
    $stmt->execute([$property_id]);
    header("Location: manage-properties.php");
    exit();
}
if (isset($_GET['reject'])) {
    $property_id = $_GET['reject'];
    $stmt = $db->prepare("UPDATE properties SET status = 'rejected' WHERE property_id = ?");
    $stmt->execute([$property_id]);
    header("Location: manage-properties.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles for admin pages */
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            background-color: #166534; /* Greenish background */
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
            background-color: #22c55e; /* Lighter green on hover */
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Greenish Sidebar Navigation -->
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
        <h1 class="text-2xl font-bold mb-4">Manage Properties</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $db->query("SELECT * FROM properties");
                $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($properties as $property) {
                    echo "<tr>
                            <td>{$property['property_id']}</td>
                            <td>{$property['title']}</td>
                            <td>{$property['price']}</td>
                            <td>{$property['status']}</td>
                            <td>
                                <a href='manage-properties.php?approve={$property['property_id']}' class='btn btn-sm btn-success'>Approve</a>
                                <a href='manage-properties.php?reject={$property['property_id']}' class='btn btn-sm btn-danger'>Reject</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>