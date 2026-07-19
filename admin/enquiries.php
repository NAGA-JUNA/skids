<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

// Handle deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM enquiries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: enquiries.php?msg=deleted");
    exit;
}

// Fetch enquiries
$result = $conn->query("SELECT * FROM enquiries ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries - Srushti Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .table-container { background: white; border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.5rem; overflow-x: auto; }
        .action-btn { background: #ff4757; color: white; padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; }
        .action-btn:hover { background: #ff6b81; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2 style="font-family: var(--font-heading); color: var(--primary); text-align: center; margin-bottom: 2rem;">Srushti Admin</h2>
        <nav>
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="enquiries.php" class="active"><i class="fa-solid fa-envelope"></i> Enquiries</a>
            <a href="gallery.php"><i class="fa-solid fa-images"></i> Gallery</a>
            <a href="logout.php" style="margin-top: 2rem; color: #ff6b6b;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Admission Enquiries</h2>
        </div>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success">Enquiry deleted successfully.</div>
        <?php endif; ?>

        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Parent Name</th>
                            <th>Phone</th>
                            <th>Child Age</th>
                            <th>Program</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['child_age']); ?></td>
                                <td><span style="background: var(--bg-gray); padding: 3px 8px; border-radius: 4px; font-size: 0.9rem;"><?php echo htmlspecialchars($row['program']); ?></span></td>
                                <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                <td>
                                    <a href="enquiries.php?delete=<?php echo $row['id']; ?>" class="action-btn" onclick="return confirm('Are you sure you want to delete this enquiry?');"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center" style="color: var(--text-light); padding: 2rem;">No enquiries found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>
