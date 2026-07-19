<?php
$base_url = '/'; 
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    if ($current_page == '' && $page == 'index.php') return 'active';
    return ($current_page == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Srushti Future Kids | Preschool in Vinukonda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime('assets/css/style.css'); ?>">
</head>
<body>

<div class="top-bar">
    <div class="container top-bar-container">
        <div class="top-bar-left">
            <i class="fa-solid fa-location-dot"></i> Vishnukundi Nagar 1st Line, Vinukonda, Andhra Pradesh
        </div>
        <div class="top-bar-right">
            <span class="top-bar-item"><i class="fa-solid fa-phone"></i> 8985414040 &nbsp;&nbsp;|&nbsp;&nbsp; <i class="fa-brands fa-whatsapp"></i> 9441323607</span>
            <span class="top-bar-item"><i class="fa-solid fa-envelope"></i> srushtifuturekids@gmail.com</span>
            <div class="top-bar-social">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
</div>

<header class="header">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <img src="assets/images/Logo/SrushtiMainLogo.png" alt="Srushti Future Kids" style="height: 62px; width: auto; display: block;">
        </a>
        
        <button class="mobile-nav-toggle" id="mobile-nav-toggle" aria-controls="main-nav" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="main-nav" id="main-nav">
            <!-- Mobile Menu Header -->
            <div class="mobile-menu-header">
                <div class="mobile-menu-logo">
                    <img src="assets/images/Logo/SrushtiMainLogo.png" alt="Srushti Future Kids">
                </div>
                <button class="mobile-menu-close" id="mobile-menu-close"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <ul id="primary-navigation" class="primary-navigation">
                <li><a href="index.php" class="<?php echo isActive('index.php'); ?>"><i class="fa-solid fa-house nav-icon"></i> Home <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="about.php" class="<?php echo isActive('about.php'); ?>"><i class="fa-solid fa-user-group nav-icon"></i> About Us <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="programs.php" class="<?php echo isActive('programs.php'); ?>"><i class="fa-solid fa-graduation-cap nav-icon"></i> Programs <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="gallery.php" class="<?php echo isActive('gallery.php'); ?>"><i class="fa-regular fa-image nav-icon"></i> Gallery <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="#" class="<?php echo isActive('facilities.php'); ?>"><i class="fa-regular fa-building nav-icon"></i> Facilities <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="contact.php" class="<?php echo isActive('contact.php'); ?>"><i class="fa-solid fa-phone nav-icon"></i> Contact Us <i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
            </ul>

            <!-- Mobile Menu Promo Card -->
            <div class="mobile-menu-promo">
                <div class="promo-text">
                    <span class="promo-title">Admissions Open</span>
                    <span class="promo-year">2026 - 2027</span>
                    <a href="contact.php" class="btn btn-pink btn-sm">Apply Now <i class="fa-solid fa-arrow-right" style="margin-left:5px;"></i></a>
                </div>
            </div>

            <!-- Mobile Menu Footer -->
            <div class="mobile-menu-footer">
                <p>Follow Us</p>
                <div class="mobile-socials">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <a href="contact.php" class="btn btn-pink btn-enquiry desktop-only">Enquiry Now</a>
        </nav>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileNavToggle = document.getElementById('mobile-nav-toggle');
    const mobileNavClose = document.getElementById('mobile-menu-close');
    const mainNav = document.getElementById('main-nav');
    
    if (mobileNavToggle && mainNav) {
        mobileNavToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            mainNav.classList.toggle('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (mainNav && mainNav.classList.contains('active')) {
            if (!mainNav.contains(e.target) && e.target !== mobileNavToggle) {
                mainNav.classList.remove('active');
            }
        }
    });
});
</script>

<main>
