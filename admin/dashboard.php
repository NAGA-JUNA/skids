<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

// Get total enquiries
$result = $conn->query("SELECT COUNT(*) as total FROM enquiries");
$total_enquiries = $result->fetch_assoc()['total'];

// Get total images
$result = $conn->query("SELECT COUNT(*) as total FROM gallery");
$total_images = $result->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Srushti Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2 style="font-family: var(--font-heading); color: var(--primary); text-align: center; margin-bottom: 2rem;">Srushti Admin</h2>
        <nav>
            <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="enquiries.php"><i class="fa-solid fa-envelope"></i> Enquiries</a>
            <a href="gallery.php"><i class="fa-solid fa-images"></i> Gallery</a>
            <a href="logout.php" style="margin-top: 2rem; color: #ff6b6b;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <h2 style="margin-bottom: 2rem;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
        
        <div class="grid-3" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <div class="card" style="border-bottom-color: var(--secondary);">
                <div style="font-size: 3rem; color: var(--secondary); margin-bottom: 1rem;"><i class="fa-solid fa-users"></i></div>
                <h3><?php echo $total_enquiries; ?></h3>
                <p style="color: var(--text-light);">Total Enquiries</p>
                <a href="enquiries.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem; margin-top: 1rem;">View All</a>
            </div>
            
            <div class="card" style="border-bottom-color: var(--accent-2);">
                <div style="font-size: 3rem; color: var(--accent-2); margin-bottom: 1rem;"><i class="fa-solid fa-image"></i></div>
                <h3><?php echo $total_images; ?></h3>
                <p style="color: var(--text-light);">Gallery Images</p>
                <a href="gallery.php" class="btn" style="background: var(--accent-2); color: white; padding: 0.5rem 1rem; font-size: 0.9rem; margin-top: 1rem;">Manage Gallery</a>
            </div>
            
            <div class="card" style="border-bottom-color: var(--primary);">
                <div style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"><i class="fa-solid fa-globe"></i></div>
                <h3>Website</h3>
                <p style="color: var(--text-light);">Live Site</p>
                <a href="../index.php" target="_blank" class="btn" style="background: var(--primary); color: white; padding: 0.5rem 1rem; font-size: 0.9rem; margin-top: 1rem;">Visit Site</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
