<?php
session_start();
include '../config/database.php';

$db = getDB();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: search.php");
    exit();
}

$stmt = $db->prepare("SELECT * FROM properties WHERE property_id = ? AND status = 'approved'");
$stmt->execute([$_GET['id']]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    echo "<div class='alert alert-danger text-center'>Property not found.</div>";
    exit();
}

// Fetch property image
$stmt = $db->prepare("SELECT image_path FROM property_images WHERE property_id = ? LIMIT 1");
$stmt->execute([$property['property_id']]);
$image = $stmt->fetch(PDO::FETCH_ASSOC);

$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($property['title']); ?> - House Brokerage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>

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
    <!-- Main Content -->
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4 text-center"><?php echo htmlspecialchars($property['title']); ?></h1>
    
    <div class="card shadow-lg p-3 mx-auto" style="max-width: 600px;">
        <div class="card-body ">

            <!-- Property Image -->
            <div class="mb-3">
                <?php if ($image): ?>
                    <img src="../<?php echo htmlspecialchars($image['image_path']); ?>" class="img-fluid rounded" style="width: 100%; height: 250px; object-fit: cover;" alt="Property Image">
                <?php else: ?>
                    <img src="../assets/img/no-image.png" class="img-fluid rounded" style="max-width: 100%; height: 250px; object-fit: cover;" alt="No Image Available">
                <?php endif; ?>
            </div>

            <p class="card-text"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            <p class="card-text"><strong>Price:</strong>₹<?php echo number_format($property['price'], 2); ?></p>
            <p class="card-text"><strong>Location:</strong> <?php echo htmlspecialchars($property['location']); ?></p>
            <p class="card-text"><strong>Type:</strong> <?php echo ucfirst(htmlspecialchars($property['type'])); ?></p>

            <!-- Contact Button -->
            <a href="../pages/contact.php" class="btn btn-primary w-100">Contact Broker</a>

            <!-- Bookmark Feature for Buyers -->
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'buyer'): ?>
                <form method="POST" class="mt-2">
                    <input type="hidden" name="property_id" value="<?php echo htmlspecialchars($property['property_id']); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <button type="submit" name="bookmark" class="btn btn-secondary w-100">Bookmark</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bookmark'])) {
                    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                        echo "<div class='alert alert-danger mt-2'>Invalid CSRF token.</div>";
                    } else {
                        $stmt = $db->prepare("INSERT IGNORE INTO bookmarks (user_id, property_id) VALUES (?, ?)");
                        if ($stmt->execute([$_SESSION['user_id'], $_POST['property_id']])) {
                            echo "<div class='alert alert-success mt-2'>Property bookmarked successfully!</div>";
                        } else {
                            echo "<div class='alert alert-danger mt-2'>Failed to bookmark.</div>";
                        }
                    }
                }
                ?>
            <?php endif; ?>
        </div>
    </div>
</div>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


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