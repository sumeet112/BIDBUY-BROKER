<?php
include '../config/config.php';
include '../config/database.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$properties = []; // Initialize to prevent undefined variable error

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM properties WHERE status = ? LIMIT 3");
    $stmt->execute(['approved']);
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: []; // Ensure an array even if no results
} catch (PDOException $e) {
    echo "<p class='text-red-500'>Error: {$e->getMessage()}</p>";
}

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <style>
        /* Custom styles for user dashboard */
        body {
            background-color: #ffffff; /* White background */
        }
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9fafb; /* Very light gray */
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
    </style>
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
            <a href="../properties/search.php" class="text-green-800 font-medium px-4 py-2 rounded-md transition duration-300 hover:bg-green-500 hover:text-white">Properties</a>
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
   

   <!-- Hero Section with Dashboard Content -->
<section class="hero bg-cover bg-center bg-fixed relative flex flex-col items-center justify-center min-h-[90vh] py-36 px-4 text-white text-center"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.75)), url('../assets/images/s6.jpg');">

    <div class="max-w-3xl">
        <!-- User Welcome Message -->
        <h1 class="text-4xl font-extrabold mb-6 animate-fade-in">
            Welcome, <?php echo htmlspecialchars($_SESSION['role']); ?>!
        </h1>

        <!-- Role-Specific Content -->
        <?php if ($_SESSION['role'] === 'buyer') { ?>
            <p class="text-lg text-gray-300 mb-6">Browse properties or bookmark your favorites.</p>
            <div class="flex justify-center space-x-4">
                <a href="../properties/search.php"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                   🔍 Search Properties
                </a>
                <a href="bookmarks.php"
                   class="bg-gray-700 hover:bg-gray-800 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                   ⭐ View Bookmarks
                </a>
            </div>

        <?php } elseif ($_SESSION['role'] === 'seller' || $_SESSION['role'] === 'broker') { ?>
            <p class="text-lg text-gray-300 mb-6">Manage your property listings.</p>
            <div class="flex justify-center space-x-4">
                <a href="my-listings.php"
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                   🏠 My Listings
                </a>
                <a href="../properties/add.php"
                   class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                   ➕ Add New Property
                </a>
            </div>

        <?php } elseif ($_SESSION['role'] === 'admin') { ?>
            <p class="text-lg text-gray-300 mb-6">Admin: Manage users and properties.</p>
            <div class="flex justify-center space-x-4">
                <a href="../admin/index.php"
                   class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                   ⚙️ Admin Panel
                </a>
            </div>
        <?php } ?>
    </div>
</section>




<!-- Counter Section -->
<section class="relative bg-green-700 text-green-400 py-16 bg-cover bg-fixed bg-center bg-no-repeat"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('../images/s6.jpg'); background-blend-mode: overlay;">
    
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <!-- Properties Listed -->
            <div class="counter-box">
                <i class="fas fa-home text-green-400 text-5xl mb-4"></i>
                <div class="counter-number text-4xl font-bold">1500+</div>
                <div class="counter-text text-lg">Properties Listed</div>
            </div>

            <!-- Happy Clients -->
            <div class="counter-box">
                <i class="fas fa-users text-green-400 text-5xl mb-4"></i>
                <div class="counter-number text-4xl font-bold">800+</div>
                <div class="counter-text text-lg">Happy Clients</div>
            </div>

            <!-- Years of Experience -->
            <div class="counter-box">
                <i class="fas fa-award text-green-400 text-5xl mb-4"></i>
                <div class="counter-number text-4xl font-bold">15+</div>
                <div class="counter-text text-lg">Years Experience</div>
            </div>

            <!-- Client Satisfaction -->
            <div class="counter-box">
                <i class="fas fa-star text-green-400 text-5xl mb-4"></i>
                <div class="counter-number text-4xl font-bold">99%</div>
                <div class="counter-text text-lg">Client Satisfaction</div>
            </div>
        </div>
    </div>
</section>
<!-- Main Content -->
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-6 text-center">Featured Properties</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php foreach ($properties as $property): ?>
            <div class="bg-white shadow-xl rounded-lg overflow-hidden w-full property-card"
                 data-type="<?php echo htmlspecialchars($property['type'])?>"
                 data-location="<?php echo htmlspecialchars($property['location'])?>"
                 data-price="<?php echo htmlspecialchars($property['price'])?>">
                <?php
                    $stmt = $db->prepare("SELECT image_path FROM property_images WHERE property_id = ? LIMIT 1");
                    $stmt->execute([$property['property_id']]);
                    $image     = $stmt->fetch(PDO::FETCH_ASSOC);
                    $imagePath = $image ? "../" . htmlspecialchars($image['image_path']) : "../images/default-house.jpg";
                ?>
                <div class="bg-cover bg-center h-64 p-4"
                    style="background-image: url('<?php echo $imagePath?>')"></div>
                <div class="p-6">
                    <p class="uppercase tracking-wide text-sm font-bold text-gray-700">
                        <?php echo ucfirst($property['type'])?>
                    </p>
                    <p class="text-3xl text-gray-900">₹<?php echo number_format($property['price'])?></p>
                    <p class="text-gray-700"> <?php echo htmlspecialchars($property['location'])?> </p>
                    <a href="../properties/view.php?id=<?php echo $property['property_id']?>"
                       class="block bg-green-500 text-white text-center py-2 px-4 rounded hover:bg-green-600 transition mt-4">
                        View Details
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

 <!-- About Us Section -->
 <section class="py-10 bg-gray-100">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">About Us</h2>
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2">
                <img src="../assets/images/s1.jpg" class="w-full rounded-lg shadow-lg" alt="About Us Image">
            </div>
            <div class="md:w-1/2 mt-6 md:mt-0 md:pl-10">
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Your Trusted Real Estate Partner</h3>
                <p class="text-gray-600 leading-relaxed">
                    At <span class="font-semibold">BIDBUY BROKER</span>, we're more than just a real estate agency. We're your 
                    partners in finding the perfect property that matches your lifestyle and aspirations. With years of 
                    experience in the real estate market, our team of dedicated professionals is committed to providing 
                    exceptional service.
                </p>
                <ul class="mt-4 space-y-2 text-gray-700">
                    <li>✔️ <span class="font-medium">Expert Market Knowledge</span></li>
                    <li>✔️ <span class="font-medium">Personalized Service</span></li>
                    <li>✔️ <span class="font-medium">Transparent Dealings</span></li>
                    <li>✔️ <span class="font-medium">Professional Guidance</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>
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