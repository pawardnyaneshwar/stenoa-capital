<?php
$page_title   = 'About Us – TradeFirm';
$current_page = 'about';
$base_path    = '';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- Page Hero -->
<section style="background:#000;padding:160px 40px 80px;margin-top:0;">
    <div style="max-width:1440px;margin:0 auto;">
        <h1 style="font-family:'Oswald',sans-serif;font-weight:600;font-size:64px;color:#fff;margin:0 0 20px;">ABOUT US</h1>
        <p style="font-family:'Inter',sans-serif;font-weight:400;font-size:20px;color:rgba(255,255,255,0.85);max-width:700px;">
            Our ambition is to become one of the most successful and respected investment firms in the
            world by consistently creating long-term value through disciplined research, strategic
            decision-making, and innovative financial thinking.
        </p>
        <a href="#" class="btn-more" style="margin-top:30px;display:inline-flex;">
            Learn More
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
</section>

<!-- About Image -->
<section class="about-section">
    <div class="container-fluid">
        <div class="about-content" data-aos="fade-right">
            <h2 class="about-title">WHO WE ARE</h2>
            <p class="about-desc">
                We are a global trading firm powered by a cutting-edge research environment and a
                world-class technology backbone. This is where the brightest minds in quant research,
                tech, and trading come together to solve the industry's greatest challenges.
                <span> We believe that collaboration fuels innovation.</span>
            </p>
            <a href="./" class="btn-more">
                Back to Home
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        <div class="about-img-wrap" data-aos="fade-left">
            <img src="assets/images/about-img.png" alt="About Us Team">
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
