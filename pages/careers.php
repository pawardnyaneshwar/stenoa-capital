<?php
$page_title   = 'Careers – TradeFirm';
$current_page = 'careers';
$base_path    = '';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- Careers Hero -->
<section style="background:#000;padding:160px 40px 80px;">
    <div style="max-width:1440px;margin:0 auto;">
        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:17px;color:#fff;margin-bottom:12px;">CAREERS</p>
        <h1 style="font-family:'Oswald',sans-serif;font-weight:600;font-size:50px;line-height:70px;background:linear-gradient(to right,#0751e2 0%,#fff 37%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;max-width:520px;margin:0 0 20px;">WORK WITH EXCEPTIONAL TALENT</h1>
        <p style="font-family:'Inter',sans-serif;font-weight:400;font-size:16px;color:rgba(255,255,255,0.85);max-width:600px;margin:0 0 30px;">
            Here, you'll be energized by the people around you. Investment professionals, engineers
            and quantitative researchers come together to learn from each other and quickly build
            extraordinary careers.
        </p>
        <div class="careers-btns">
            <a href="#students" class="btn-students">
                Students &amp; Graduates
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="#experienced" class="btn-professionals" style="color:#fff;border-color:rgba(255,255,255,0.3);">
                Experienced Professionals
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Careers Image -->
<section class="section-fullimg">
    <img src="assets/images/careers-img.png" alt="Careers at TradeFirm" loading="lazy">
</section>

<!-- Careers Info -->
<section id="students" style="padding:80px 40px;background:#fff;">
    <div style="max-width:1440px;margin:0 auto;">
        <h2 style="font-family:'Oswald',sans-serif;font-weight:600;font-size:40px;color:#000;margin-bottom:20px;">Students &amp; Graduates</h2>
        <p style="font-family:'Inter',sans-serif;font-size:16px;color:#333;max-width:700px;line-height:1.7;">
            Start your career at one of the world's most innovative trading firms. We offer
            internships, graduate programs, and entry-level roles across trading, technology,
            and research.
        </p>
    </div>
</section>

<section id="experienced" style="padding:80px 40px;background:#f5f5f5;">
    <div style="max-width:1440px;margin:0 auto;">
        <h2 style="font-family:'Oswald',sans-serif;font-weight:600;font-size:40px;color:#000;margin-bottom:20px;">Experienced Professionals</h2>
        <p style="font-family:'Inter',sans-serif;font-size:16px;color:#333;max-width:700px;line-height:1.7;">
            Bring your expertise to a firm that values deep knowledge and bold thinking. We're
            always looking for experienced professionals in quantitative research, software
            engineering, trading, and risk management.
        </p>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
