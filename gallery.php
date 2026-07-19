<?php 
require_once 'includes/db.php';
include 'includes/header.php'; 

// Fetch gallery images
$result = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
?>

<!-- Page Header -->
<div style="background: var(--primary); color: white; padding: 4rem 0; text-align: center;">
    <div class="container">
        <h1 style="color: white; font-size: 3rem; margin-bottom: 0;">Our Gallery</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="text-center">
            <p style="max-width: 700px; margin: 0 auto 3rem; font-size: 1.1rem; color: var(--text-light);">
                Catch a glimpse of the joyful learning, events, and everyday fun at Srushti Future Kids!
            </p>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="gallery-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="gallery-item">
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Gallery Image" loading="lazy">
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card text-center" style="padding: 4rem; background: var(--bg-gray);">
                <i class="fa-regular fa-images text-light" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-light);">More memories coming soon!</h3>
                <p>Check back later for new pictures.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
