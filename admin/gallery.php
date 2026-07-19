<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

$upload_dir = '../assets/images/gallery/';
$msg = '';
$msg_type = '';

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    // Check if image is valid
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    if (in_array($file['type'], $allowed_types) && $file['size'] < 5000000) { // 5MB limit
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid('gallery_') . '.' . $extension;
        $target_file = $upload_dir . $new_filename;
        $db_path = 'assets/images/gallery/' . $new_filename;
        
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO gallery (image_path) VALUES (?)");
            $stmt->bind_param("s", $db_path);
            if ($stmt->execute()) {
                $msg = "Image uploaded successfully.";
                $msg_type = "success";
            }
            $stmt->close();
        } else {
            $msg = "Failed to move uploaded file.";
            $msg_type = "danger";
        }
    } else {
        $msg = "Invalid file type or size too large (Max 5MB).";
        $msg_type = "danger";
    }
}

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get image path first to delete file
    $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $file_path = '../' . $row['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        $del_stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
        $del_stmt->bind_param("i", $id);
        $del_stmt->execute();
        $del_stmt->close();
        
        header("Location: gallery.php?msg=deleted");
        exit;
    }
    $stmt->close();
}

if(isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $msg = "Image deleted successfully.";
    $msg_type = "success";
}

// Fetch Images
$result = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - Srushti Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .upload-card { background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 2rem; }
        .gallery-admin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
        .gallery-item { position: relative; border-radius: 10px; overflow: hidden; aspect-ratio: 1; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        .delete-btn { position: absolute; top: 10px; right: 10px; background: rgba(255, 71, 87, 0.9); color: white; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: var(--transition); }
        .delete-btn:hover { background: #ff4757; transform: scale(1.1); }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2 style="font-family: var(--font-heading); color: var(--primary); text-align: center; margin-bottom: 2rem;">Srushti Admin</h2>
        <nav>
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="enquiries.php"><i class="fa-solid fa-envelope"></i> Enquiries</a>
            <a href="gallery.php" class="active"><i class="fa-solid fa-images"></i> Gallery</a>
            <a href="logout.php" style="margin-top: 2rem; color: #ff6b6b;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <h2>Manage Gallery</h2>
        
        <?php if(!empty($msg)): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="upload-card">
            <h3 style="margin-bottom: 1rem;">Upload New Image</h3>
            <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 1rem; align-items: center;">
                <input type="file" name="image" required accept="image/jpeg, image/png, image/webp" class="form-control" style="max-width: 400px;">
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
            <small style="color: var(--text-light); margin-top: 5px; display: block;">Formats: JPG, PNG, WEBP. Max size: 5MB.</small>
        </div>

        <div class="gallery-admin-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="gallery-item">
                        <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Gallery Image">
                        <a href="gallery.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this image?');" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; color: var(--text-light);">No images uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>
