<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'seller' && $_SESSION['role'] !== 'broker')) {
    header("Location: ../auth/login.php");
    exit();
}

$message = ''; // Initialize the message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../config/database.php';
    $db = getDB();
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $type = $_POST['type'];
    $created_by = $_SESSION['user_id'];

    $stmt = $db->prepare("INSERT INTO properties (title, description, price, location, type, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $description, $price, $location, $type, $created_by])) {
        $property_id = $db->lastInsertId();

        // Handle image upload (simplified; assumes single image for now)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = 'assets/images/' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../' . $image_path)) {
                $stmt = $db->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
                $stmt->execute([$property_id, $image_path]);
            }
        }

        $message = "<p class='text-green-500'>Property added successfully!</p>";
    } else {
        $message = "<p class='text-red-500'>Error adding property. Please try again.</p>";
    }
}

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- < flashes name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title>Add Property - House Brokerage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>
    <!-- <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">House Brokerage</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="../users/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav> -->
    <nav class="bg-white shadow-md sticky top-0 z-50 py-4">
    <div class="container mx-auto flex items-center justify-between px-4">
        <a href="#" class="flex items-center">
            <img src="../assets/images/logo2.jpg" alt="Logo" class="w-12 h-12 rounded-lg shadow-md transform transition-transform duration-300 hover:scale-105">
            <h4 class="text-green-800 font-bold text-xl ml-4 tracking-wide">BIDBUY BROKER</h4>
        </a>
        <div class="hidden lg:flex space-x-6">
            <a href="../users/dashboard.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">Home</a>
            <a href="search.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">Properties</a>
            <a href="../pages/about.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">About Us</a>
            <a href="../pages/contact.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">Contact</a>

            <?php if ($isLoggedIn): ?>
                <a href="../users/profile.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">Profile</a>
                <?php if ($userRole === 'seller' || $userRole === 'broker'): ?>
                    <a href="../users/my-listings.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">My Listings</a>
                <?php endif; ?>
                <a href="../auth/logout.php" class="border-2 border-green-500 text-green-500 font-medium px-6 py-2 rounded-full transition duration-300 hover:bg-green-500 hover:text-white hover:shadow-md transform hover:-translate-y-1">Logout</a>
            <?php else: ?>
                <a href="../auth/login.php" class="border-2 border-green-500 text-green-500 font-medium px-6 py-2 rounded-full transition duration-300 hover:bg-green-500 hover:text-white hover:shadow-md transform hover:-translate-y-1">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

     <div class="container mx-auto p-4 max-w-md">
        <h1 class="text-2xl font-bold mb-4">Add New Property</h1>

        <?= $message ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter property title (e.g., Spacious 2BHK Apartment)" required>
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" placeholder="Write a short description of the property..." required></textarea>
            </div>
            <div>
                <label class="form-label">Price (₹)</label>
                <input type="number" name="price" class="form-control" placeholder="Enter price (e.g., 5000000)" step="0.01" required>
            </div>
            <div>
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" placeholder="Enter location (e.g., Mumbai, India)" required>
            </div>
            <div>
                <label class="form-label">Type</label>
                <select name="type" class="form-control" required>
                    <option value="sale">For Sale</option>
                    <option value="rent">For Rent</option>
                </select>
            </div>
            <div>
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary w-full">Add Property</button>
        </form>
    </div>

   <!-- Footer -->
<footer class="bg-green-800 text-green-200 py-10">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8  md:text-left">
            <!-- Company Info -->
            <div>
                <h5 class="text-lg font-bold mb-2 text-white">BIDBUY BROKER</h5>
                <div class="w-10 h-1 bg-green-500 mb-3"></div>
                <p class="text-green-300">Your trusted partner in finding the perfect property. We are committed to helping you find the home of your dreams.</p>
                <div class="flex justify-center md:justify-start space-x-3 mt-4">
                    <a href="#" class="bg-green-600 text-white w-8 h-8 flex items-center justify-center rounded-full hover:bg-green-700"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="bg-green-600 text-white w-8 h-8 flex items-center justify-center rounded-full hover:bg-green-700"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="bg-green-600 text-white w-8 h-8 flex items-center justify-center rounded-full hover:bg-green-700"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="bg-green-600 text-white w-8 h-8 flex items-center justify-center rounded-full hover:bg-green-700"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h5 class="text-lg font-bold mb-2 text-white">Quick Links</h5>
                <div class="w-10 h-1 bg-green-500 mb-3"></div>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-white"><i class="fas fa-angle-right mr-2"></i> Property Management</a></li>
                    <li><a href="#" class="hover:text-white"><i class="fas fa-angle-right mr-2"></i> Real Estate Consulting</a></li>
                    <li><a href="#" class="hover:text-white"><i class="fas fa-angle-right mr-2"></i> Home Staging</a></li>
                    <li><a href="#" class="hover:text-white"><i class="fas fa-angle-right mr-2"></i> Market Analysis</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h5 class="text-lg font-bold mb-2 text-white">Contact Info</h5>
                <div class="w-10 h-1 bg-green-500 mb-3"></div>
                <ul class="space-y-3">
                    <li class="flex items-center justify-center md:justify-start space-x-3">
                        <i class="fas fa-envelope text-green-400"></i>
                        <p>info@bidbuybroker.com</p>
                    </li>
                    <li class="flex items-center justify-center md:justify-start space-x-3">
                        <i class="fas fa-phone text-green-400"></i>
                        <p>+123 456 7890</p>
                    </li>
                    <li class="flex items-center justify-center md:justify-start space-x-3">
                        <i class="fas fa-map-marker-alt text-green-400"></i>
                        <p>123 Main Street, Ptown, India</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="text-center text-green-300 text-sm mt-6 border-t border-green-700 pt-4">
        © 2025 BIDBUY BROKER. All rights reserved.
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>