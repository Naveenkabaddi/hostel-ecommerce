<?php
require_once 'includes/config.php';

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $success = 'Message sent successfully! We will get back to you soon.';
    }
}

$page_title = 'Contact Us';
include 'includes/header.php';
?>

<div class="contact-page">
    <h1><i class="fas fa-envelope"></i> Contact Us</h1>
    <p style="color:var(--text-light);margin-bottom:8px;">Have a question or need help? We'd love to hear from you!</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <div class="contact-grid">
        <div>
            <div class="auth-card" style="max-width:100%;">
                <form method="POST" id="contactForm" onsubmit="return validateForm('contactForm')">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" required placeholder="John Doe" value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Your Email *</label>
                        <input type="email" name="email" required placeholder="john@example.com" value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="How can we help?">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" required placeholder="Write your message here..." style="min-height:120px;"></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
        <div class="contact-info-cards">
            <div class="contact-info-card">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Our Location</h4>
                    <p>Hostel Campus, University Road,<br>Near Academic Block, City - 110001</p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h4>Phone</h4>
                    <p>+91 98765 43210<br>+91 87654 32109</p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>support@hostelmarket.com<br>help@hostelmarket.com</p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Working Hours</h4>
                    <p>Monday - Saturday: 9 AM - 8 PM<br>Sunday: 10 AM - 4 PM</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
