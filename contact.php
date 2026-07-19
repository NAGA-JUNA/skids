<?php
require_once 'includes/db.php';

$success_msg = '';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $parent_name = $conn->real_escape_string(trim($_POST['name']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $child_name = $conn->real_escape_string(trim($_POST['child_name']));
    $grade = $conn->real_escape_string(trim($_POST['program']));
    $message = $conn->real_escape_string(trim($_POST['message']));

    if (empty($parent_name) || empty($phone) || empty($child_name) || empty($grade)) {
        $error_msg = "Please fill all required fields.";
    } else {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO enquiries (parent_name, phone, child_name, grade, message, source) VALUES (?, ?, ?, ?, ?, 'website')");
        $stmt->bind_param("sssss", $parent_name, $phone, $child_name, $grade, $message);
        
        if ($stmt->execute()) {
            $success_msg = "Thank you! Your enquiry has been submitted. We will contact you shortly.";
        } else {
            $error_msg = "Something went wrong. Please try again later.";
        }
        $stmt->close();
    }
}

include 'includes/header.php'; 
?>

<!-- Page Header -->
<div style="background: var(--secondary); color: white; padding: 4rem 0; text-align: center;">
    <div class="container">
        <h1 style="color: white; font-size: 3rem; margin-bottom: 0;">Contact Us</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem;">
            
            <!-- Contact Info -->
            <div>
                <h2 style="color: var(--accent-3); margin-bottom: 1.5rem;">Get in Touch</h2>
                <p style="color: var(--text-light); margin-bottom: 2rem; font-size: 1.1rem;">
                    We would love to hear from you! Visit our campus, give us a call, or send an enquiry online.
                </p>
                
                <div class="card" style="margin-bottom: 1.5rem; text-align: left; padding: 1.5rem; display: flex; align-items: flex-start; gap: 15px; border-bottom: none;">
                    <div style="color: var(--secondary); font-size: 1.5rem; margin-top: 5px;"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Our Location</h4>
                        <p style="color: var(--text-light); margin: 0;">Vishnukundi Nagar,<br>Vinukonda, Andhra Pradesh</p>
                    </div>
                </div>
                
                <div class="card" style="margin-bottom: 1.5rem; text-align: left; padding: 1.5rem; display: flex; align-items: flex-start; gap: 15px; border-bottom: none;">
                    <div style="color: var(--primary); font-size: 1.5rem; margin-top: 5px;"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Phone Numbers</h4>
                        <p style="color: var(--text-light); margin: 0;">+91 8985414040<br>+91 9441323607</p>
                    </div>
                </div>

                <div class="card" style="text-align: left; padding: 1.5rem; display: flex; align-items: flex-start; gap: 15px; border-bottom: none;">
                    <div style="color: var(--accent-2); font-size: 1.5rem; margin-top: 5px;"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Office Hours</h4>
                        <p style="color: var(--text-light); margin: 0;">Monday - Saturday<br>9:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card" style="border-bottom: none;">
                <h2 style="color: var(--accent-3); margin-bottom: 1.5rem;">Admission Enquiry</h2>
                
                <?php if(!empty($success_msg)): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                
                <?php if(!empty($error_msg)): ?>
                    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Parent/Guardian Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" required placeholder="Enter 10-digit number">
                    </div>
                    <div class="form-group">
                        <label>Child's Name *</label>
                        <input type="text" name="child_name" class="form-control" required placeholder="Enter child's full name">
                    </div>
                    <div class="form-group">
                        <label>Program of Interest *</label>
                        <select name="program" class="form-control" required>
                            <option value="">Select a Program</option>
                            <option value="Playgroup">Playgroup (1.5 - 2.5 Yrs)</option>
                            <option value="Nursery">Nursery (2.5 - 3.5 Yrs)</option>
                            <option value="Junior KG">Junior KG (3.5 - 4.5 Yrs)</option>
                            <option value="Senior KG">Senior KG (4.5 - 5.5 Yrs)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Any Message / Questions?</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Optional"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Enquiry</button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
