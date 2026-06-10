<?php 
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - House Brokerage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   

</head>
<body>
   
    <!-- Hardcoded Header -->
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