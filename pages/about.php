<?php
$page_title   = 'About Us – TradeFirm';
$current_page = 'about';
$base_path    = '';
$extra_css    = ['assets/css/about-us.css'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- ============================================================
     SECTION 1 — HERO BANNER
     Built for the Next Generation of Global Trading
     ============================================================ -->
<section class="au-hero">
    <!-- Decorative radial gradient blob -->
    <div class="au-hero__blob" aria-hidden="true"></div>

    <!-- Centered heading + CTA -->
    <div class="au-hero__text" data-aos="fade-up">
        <div class="au-container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 text-center">
                    <h1 class="au-hero__heading">
                        Built for the next generation<br>of global trading
                    </h1>
                    <p class="au-hero__sub">
                        We believe great digital experiences are not created by chance
                    </p>
                    <div class="au-hero__btns d-flex justify-content-center flex-wrap gap-2">
                        <a href="#team" class="au-btn au-btn--solid">
                            Meet the team
                            <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19 19" fill="none" width="19" height="19" aria-hidden="true">
                                <path d="M15.098 3.60238C15.2637 3.60238 15.3978 3.7365 15.3978 3.90219V11.0272C15.3978 11.1929 15.2637 11.327 15.098 11.327H13.515C13.3493 11.327 13.2142 11.1929 13.2142 11.0272V7.32992L4.6742 15.87C4.55705 15.9871 4.36656 15.9871 4.2494 15.87L3.13026 14.7508C3.07409 14.6947 3.04248 14.6183 3.04237 14.5389C3.04236 14.4593 3.07399 14.3823 3.13026 14.326L11.6703 5.78598H7.97303C7.80735 5.78598 7.67323 5.65088 7.67323 5.4852V3.90219C7.67323 3.7365 7.80735 3.60239 7.97303 3.60238H15.098Z" fill="white" stroke="white" stroke-linejoin="round" stroke-width="0.6"/>
                            </svg>
                        </a>
                        <a href="#about" class="au-btn au-btn--outline">
                            Learn more
                            <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                                <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="black" stroke="black" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dual image panels -->
    <div class="au-container">
        <div class="au-hero__panels" role="img" aria-label="Hero imagery">
            <div class="au-hero__panel au-hero__panel--left" data-aos="fade-right" data-aos-delay="200">
                <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/hero-left.png"
                     alt="Global trading workspace" loading="lazy">
            </div>
            <div class="au-hero__panel au-hero__panel--right" data-aos="fade-left" data-aos-delay="400">
                <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/hero-right.png"
                     alt="Our team" loading="lazy">
            </div>
        </div>
    </div>
</section>
<!-- /SECTION 1 -->


<!-- ============================================================
     SECTION 2 — ABOUT / MISSION  (black bg)
     Our commitment to tailored staffing solutions
     ============================================================ -->
<section class="au-about bg-black" id="about">
    <div class="au-container">
        <div class="row align-items-center">

            <!-- Left: copy -->
            <div class="col-lg-6 d-flex align-items-center">
                <div class="au-about__copy" data-aos="fade-right">
                    <h2 class="au-about__heading text-uppercase">
                        Our commitment to<br>tailored staffing<br>solutions
                    </h2>
                    <p class="au-about__body">
                        Founded with a passion for connecting talent and opportunity, we have
                        dedicated ourselves to providing customized staffing solutions that meet
                        the unique needs of every client. Our mission is to empower businesses
                        to thrive by delivering the right people at the right time.
                    </p>
                    <a href="#contact" class="au-btn btn-contact-us mt-2">
                        Contact Us
                        <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                            <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="white" stroke="white" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right: photo -->
            <div class="col-lg-6">
                <div class="au-about__img-wrap" data-aos="fade-left">
                    <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/about-portrait.png"
                         alt="Staffing solutions" loading="lazy">
                </div>
            </div>

        </div>
    </div>
</section>
<!-- /SECTION 2 -->


<!-- ============================================================
     SECTION 3 — STATS COUNTER
     40%+ · ~270 · 100+
     ============================================================ -->
<section class="au-stats bg-white stats-section">
    <div class="au-container">
        <div class="au-stats-row" data-aos="fade-up">
            <!-- Spacer to push content to the right, exactly like the homepage -->
            <div class="au-stats__spacer d-none d-lg-block"></div>

            <!-- Stat 1 -->
            <div class="au-stats__item">
                <div class="au-stats__num">
                    <span data-target="40">40</span><span class="au-stats__sup">%+</span>
                </div>
                <p class="au-stats__label">Team members who hold an advanced degree</p>
            </div>

            <!-- Stat 2 -->
            <div class="au-stats__item">
                <div class="au-stats__num">
                    <span class="au-stats__tilde">~</span><span data-target="270">270</span>
                </div>
                <p class="au-stats__label">
                    PhDs across ~60 fields of study, from aeronautics and atmospheric
                    science to computer engineering
                </p>
            </div>

            <!-- Stat 3 -->
            <div class="au-stats__item">
                <div class="au-stats__num">
                    <span data-target="100">100</span><span class="au-stats__sup">+</span>
                </div>
                <p class="au-stats__label">Countries represented</p>
            </div>

        </div>
    </div>
</section>
<!-- /SECTION 3 -->


<!-- ============================================================
     SECTION 4 — GALLERY STRIP
     Three-column image grid
     ============================================================ -->
<section class="au-gallery" aria-label="Photo gallery">
    <div class="au-container">
        <div class="row g-3">

            <!-- Card 1 — has top-left logo badge -->
            <div class="col-md-4 col-12" data-aos="fade-up" data-aos-delay="0">
                <div class="au-gallery__card">
                    <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/gallery-1.png"
                         alt="Gallery photo 1" loading="lazy" class="au-gallery__img">
                    <div class="au-gallery__badge au-gallery__badge--tl">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/gallery-logo-1.png"
                             alt="" loading="lazy">
                    </div>
                </div>
            </div>

            <!-- Card 2 — muted/translucent, centered logo -->
            <div class="col-md-4 col-12" data-aos="fade-up" data-aos-delay="150">
                <div class="au-gallery__card au-gallery__card--muted d-flex align-items-center justify-content-center">
                    <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/gallery-center-logo.png"
                         alt="Partner logo" loading="lazy" class="au-gallery__center-logo">
                </div>
            </div>

            <!-- Card 3 — has top-right logo badge -->
            <div class="col-md-4 col-12" data-aos="fade-up" data-aos-delay="300">
                <div class="au-gallery__card">
                    <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/gallery-3.png"
                         alt="Gallery photo 3" loading="lazy" class="au-gallery__img">
                    <div class="au-gallery__badge au-gallery__badge--tr">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/gallery-logo-2.png"
                             alt="" loading="lazy">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- /SECTION 4 -->


<!-- ============================================================
     SECTION 5 — HOW WE WORK  (black bg)
     DISCOVER · CREATE · DELIVER · IMPACT
     ============================================================ -->
<section class="au-how bg-black" id="how-we-work">
    <div class="au-container">

        <!-- Heading -->
        <div class="row mb-2">
            <div class="col-12">
                <h2 class="au-section-heading" data-aos="fade-up">How We Work</h2>
            </div>
        </div>

        <!-- Row 1: DISCOVER (highlighted) · CREATE · DELIVER -->
        <div class="row g-4 g-xxl-5 mb-4 mb-lg-5 justify-content-center">

            <!-- DISCOVER — green card -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="au-how__card au-how__card h-100">
                    <div class="au-how__icon">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/icon-discover.png"
                             alt="" loading="lazy" width="65" height="80">
                    </div>
                    <h3 class="au-how__title">Discover</h3>
                    <p class="au-how__body">
                        Analyzing market inefficiencies and identifying unique data edges to map
                        out high-alpha strategies. We dive deep into global market structures,
                        collaborative insights, and complex datasets to build a bulletproof
                        quantitative foundation for our models.
                    </p>
                </div>
            </div>

            <!-- CREATE -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
                <div class="au-how__card h-100">
                    <div class="au-how__icon">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/icon-create.png"
                             alt="" loading="lazy" width="65" height="80">
                    </div>
                    <h3 class="au-how__title">Create</h3>
                    <p class="au-how__body">
                        Engineering high-frequency infrastructure and backtesting predictive
                        mathematical models. This is where our quant researchers and developers
                        collaborate, transforming raw ideas into institutional-grade algorithms
                        using a world-class technology backbone.
                    </p>
                </div>
            </div>

            <!-- DELIVER -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="au-how__card h-100">
                    <div class="au-how__icon">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/icon-deliver.png"
                             alt="" loading="lazy" width="65" height="80">
                    </div>
                    <h3 class="au-how__title">Deliver</h3>
                    <p class="au-how__body">
                        Deploying low-latency trading systems to execute precision strategies in
                        global markets. We continuously optimize our live systems, solving the
                        industry's greatest execution challenges while managing risk in real-time.
                    </p>
                </div>
            </div>

        </div>

        <!-- Row 2: OPTIMISE · IMPACT (left-aligned) -->
        <div class="row g-4 g-xxl-5 justify-content-start">

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="au-how__card h-100">
                    <div class="au-how__icon">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/icon-optimise.png"
                             alt="" loading="lazy" width="65" height="80">
                    </div>
                    <h3 class="au-how__title">Optimise</h3>
                    <p class="au-how__body">
                        Deploying low-latency trading systems to execute precision strategies in
                        global markets. We continuously optimize our live systems, solving the
                        industry's greatest execution challenges while managing risk in real-time.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
                <div class="au-how__card h-100">
                    <div class="au-how__icon">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/icon-impact.png"
                             alt="" loading="lazy" width="65" height="80">
                    </div>
                    <h3 class="au-how__title">Impact</h3>
                    <p class="au-how__body">
                        We focus on creating work that delivers real value and lasting results.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- /SECTION 5 -->


<!-- ============================================================
     SECTION 6 — OUR TEAM  (white bg)
     ============================================================ -->
<section class="au-team bg-white" id="team">
    <div class="au-container">

        <div class="row mb-4 mb-lg-5">
            <div class="col-12">
                <h2 class="au-section-heading au-section-heading--dark" data-aos="fade-up">Our Team</h2>
            </div>
        </div>

        <div class="row g-4">

            <!-- Member 1 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <article class="au-team__card">
                    <div class="au-team__img-wrap">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/team-member-1.png"
                             alt="Sophia Bennet" loading="lazy">
                    </div>
                    <div class="au-team__info">
                        <h3 class="au-team__name">Sophia Bennet</h3>
                        <p class="au-team__role">The Risk &amp; Allocation Expert</p>
                    </div>
                </article>
            </div>

            <!-- Member 2 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
                <article class="au-team__card">
                    <div class="au-team__img-wrap">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/team-member-2.png"
                             alt="Sophia Bennet" loading="lazy">
                    </div>
                    <div class="au-team__info">
                        <h3 class="au-team__name">Sophia Bennet</h3>
                        <p class="au-team__role">The Risk &amp; Allocation Expert</p>
                    </div>
                </article>
            </div>

            <!-- Member 3 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <article class="au-team__card">
                    <div class="au-team__img-wrap">
                        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/team-member-3.png"
                             alt="Sophia Bennet" loading="lazy">
                    </div>
                    <div class="au-team__info">
                        <h3 class="au-team__name">Sophia Bennet</h3>
                        <p class="au-team__role">The Risk &amp; Allocation Expert</p>
                    </div>
                </article>
            </div>

        </div>
    </div>
</section>
<!-- /SECTION 6 -->


<!-- ============================================================
     SECTION 7 — CTA "WORK WITH US TODAY"  (#ddeaff bg)
     ============================================================ -->
<section class="au-cta" id="contact" aria-label="Call to action">
    <!-- Full-bleed background image -->
    <div class="au-cta__bg">
        <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/cta-bg.png" alt="" aria-hidden="true" loading="lazy">
    </div>

    <!-- Soft radial glow (left side) -->
    <div class="au-cta__glow" aria-hidden="true"></div>

    <div class="au-container au-cta__inner">
        <div class="row align-items-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <h2 class="au-cta__heading" data-aos="fade-right">Work with<br> us today</h2>
                <a href="#contact" class="au-btn au-btn--solid mt-4 mt-lg-5" data-aos="fade-up" data-aos-delay="200">
                    Start a project
                    <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                        <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="white" stroke="white" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
