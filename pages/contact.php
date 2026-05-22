<?php
$page_title   = 'Contact – TradeFirm';
$current_page = 'contact';
$base_path    = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<section style="background:#000;padding:160px 40px 80px;min-height:100vh;">
    <div style="max-width:800px;margin:0 auto;">
        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:17px;color:#598aec;margin-bottom:12px;text-transform:uppercase;">Contact</p>
        <h1 style="font-family:'Oswald',sans-serif;font-weight:600;font-size:50px;color:#fff;margin-bottom:40px;">GET IN TOUCH</h1>

        <?php
        $sent = false;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
            $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
            $message = htmlspecialchars(trim($_POST['message'] ?? ''));
            if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                /* In production: send email via mail() or SMTP library */
                $sent = true;
            } else {
                $error = 'Please fill in all fields with a valid email address.';
            }
        }
        ?>

        <?php if ($sent): ?>
            <div style="background:#0751e2;color:#fff;padding:20px 24px;font-family:'Inter',sans-serif;font-size:16px;margin-bottom:30px;">
                Thank you! Your message has been received.
            </div>
        <?php elseif ($error): ?>
            <div style="background:#c0392b;color:#fff;padding:20px 24px;font-family:'Inter',sans-serif;font-size:16px;margin-bottom:30px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" style="display:flex;flex-direction:column;gap:20px;">
            <div>
                <label style="font-family:'Inter',sans-serif;font-weight:500;font-size:14px;color:rgba(255,255,255,0.7);display:block;margin-bottom:8px;">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe"
                    style="width:100%;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;padding:14px 16px;font-family:'Inter',sans-serif;font-size:16px;outline:none;">
            </div>
            <div>
                <label style="font-family:'Inter',sans-serif;font-weight:500;font-size:14px;color:rgba(255,255,255,0.7);display:block;margin-bottom:8px;">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com"
                    style="width:100%;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;padding:14px 16px;font-family:'Inter',sans-serif;font-size:16px;outline:none;">
            </div>
            <div>
                <label style="font-family:'Inter',sans-serif;font-weight:500;font-size:14px;color:rgba(255,255,255,0.7);display:block;margin-bottom:8px;">Message</label>
                <textarea name="message" required rows="6" placeholder="How can we help you?"
                    style="width:100%;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;padding:14px 16px;font-family:'Inter',sans-serif;font-size:16px;outline:none;resize:vertical;"></textarea>
            </div>
            <div>
                <button type="submit"
                    style="background:#0751e2;color:#fff;border:none;padding:14px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:500;font-size:17px;cursor:pointer;display:inline-flex;align-items:center;gap:10px;transition:background 0.2s;"
                    onmouseover="this.style.background='#0641c0'" onmouseout="this.style.background='#0751e2'">
                    Send Message
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
