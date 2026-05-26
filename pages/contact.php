<?php
$page_title   = 'Contact – TradeFirm';
$current_page = 'contact';
$base_path    = '';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<?php
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['fullname'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        /* In production: send email via mail() or SMTP library */
        $sent = true;
    } else {
        $error = 'Please fill in all fields with a valid email address.';
    }
}
?>

<section class="contact-section">
    <div class="contact-container">
        
        <!-- Header -->
        <div class="contact-header">
            <h1 class="contact-title">GET IN TOUCH</h1>
            <p class="contact-subtitle">Let's talk about your project and bring your ideas to life.</p>
        </div>

        <!-- Banner Image -->
        <div class="contact-banner-wrap">
            <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/images/contactus.png" alt="Contact Us" class="contact-banner-img">
        </div>

        <!-- Content Row (Info + Form) -->
        <div class="contact-content-grid">
            
            <!-- Left Column: Info -->
            <div class="contact-info-col">
                <div class="contact-info-item">
                    <span class="info-label">CALL US</span>
                    <a href="tel:+2210685689696" class="info-value">[ + 221] 0685689696</a>
                </div>
                <div class="contact-info-item">
                    <span class="info-label">ADDRESS</span>
                    <address class="info-value">123 Main Street, Suite 400, Cityville, ST 12345</address>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="contact-form-col">
                <?php if ($sent): ?>
                    <div class="contact-alert success">
                        Thank you! Your message has been received.
                    </div>
                <?php elseif ($error): ?>
                    <div class="contact-alert error">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="contact-form-form">
                    <div class="form-row">
                        <!-- Full Name -->
                        <div class="form-group half">
                            <label class="form-label">FULL NAME</label>
                            <input type="text" name="fullname" required placeholder="Alex Anderson" class="form-input" />
                            <div class="input-line"></div>
                        </div>
                        <!-- Email -->
                        <div class="form-group half">
                            <label class="form-label">EMAIL ADDRESS</label>
                            <input type="email" name="email" required placeholder="Your email address" class="form-input" />
                            <div class="input-line"></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Phone -->
                        <div class="form-group half">
                            <label class="form-label">PHONE NUMBER</label>
                            <input type="tel" name="phone" required placeholder="Your number" class="form-input" />
                            <div class="input-line"></div>
                        </div>
                        <!-- Subject -->
                        <div class="form-group half">
                            <label class="form-label">SUBJECT</label>
                            <select name="subject" required class="form-select">
                                <option value="" disabled selected>Select one</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Project Quote">Project Quote</option>
                                <option value="Support">Support</option>
                                <option value="Other">Other</option>
                            </select>
                            <div class="input-line"></div>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-group full">
                        <label class="form-label">MESSAGE</label>
                        <textarea name="message" required placeholder="Write your message here" rows="4" class="form-textarea"></textarea>
                        <div class="input-line"></div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-contact-submit-new">
                        <span class="btn-text">Submit</span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
