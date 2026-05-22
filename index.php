<?php
$page_title   = 'TradeFirm – Where Collaboration Fuels Innovation';
$current_page = 'home';
$base_path    = '';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- ═══════════════════════════════════════════════
     HERO SECTION
     ═══════════════════════════════════════════════ -->
<section class="hero-section" id="home">
    <img src="assets/images/hero-bg.png" alt="Hero Background" class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="hero-content" data-aos="fade-right">
        <h1 class="hero-title">WHERE COLLABORATION FUELS INNOVATION</h1>
        <p class="hero-desc">
            Global trading firm powered by a cutting-edge research environment and a world-class
            technology backbone. This is where the brightest minds in quant research, tech, and
            trading come together to solve the industry's greatest challenges.
        </p>
    </div>
</section>

<!-- Ticker Bar -->
<div class="ticker-bar">
    <div class="ticker-track">
        <span class="ticker-text">Bys 36&nbsp;Years of trading &nbsp;*&nbsp; 9000+ servers across 9 countries &nbsp;*&nbsp; 10&nbsp;Offices &nbsp;*&nbsp; +70&nbsp;Nationalities &nbsp;*&nbsp; +1900&nbsp;Employees &nbsp;*&nbsp; +120&nbsp;Trading venues &nbsp;*&nbsp; Petabytes of Data &nbsp;&nbsp;&nbsp;</span>
        <span class="ticker-text">Bys 36&nbsp;Years of trading &nbsp;*&nbsp; 9000+ servers across 9 countries &nbsp;*&nbsp; 10&nbsp;Offices &nbsp;*&nbsp; +70&nbsp;Nationalities &nbsp;*&nbsp; +1900&nbsp;Employees &nbsp;*&nbsp; +120&nbsp;Trading venues &nbsp;*&nbsp; Petabytes of Data &nbsp;&nbsp;&nbsp;</span>
    </div>
</div>

<!-- ═══════════════════════════════════════════════
     ABOUT US SECTION
     ═══════════════════════════════════════════════ -->
<section class="about-section" id="about">
    <div class="container-fluid">
        <div class="about-content" data-aos="fade-right">
            <h2 class="about-title">ABOUT US</h2>
            <p class="about-desc">
                Our ambition is to become one of the most successful and respected investment firms
                in the world by consistently creating long-term value through disciplined research, strategic
                <span>decision-making, and innovative financial thinking.</span>
            </p>
            <a href="pages/about.php" class="btn-more">
                More about us
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        <div class="about-img-wrap" data-aos="fade-left">
            <img src="assets/images/about-img.png" alt="About Us – Investment team">
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════
     WHAT WE DO SECTION
     ═══════════════════════════════════════════════ -->
<section class="whatwedo-section" id="services">
    <div class="whatwedo-inner">
        <p class="section-label" data-aos="fade-up">WHAT WE DO</p>
        <h2 class="whatwedo-title" data-aos="fade-up" data-aos-delay="100">
            Powering Tomorrow with Smart Technology
        </h2>
        <p class="whatwedo-desc" data-aos="fade-up" data-aos-delay="150">
            We create smart digital solutions that help businesses grow, perform better, and stay ahead
            in a fast-changing digital world. Our team combines modern technology, creative thinking,
            automation, and strong digital strategies to build solutions that are practical, reliable,
            and future-ready. We focus on improving business operations, enhancing customer experience,
            increasing efficiency, and delivering measurable results. From website development and
            software solutions to digital transformation, IT consulting, and smart automation, we work
            closely with businesses to understand their goals and create technology that supports
            long-term success. Our aim is to simplify complex processes, solve real business challenges,
            and help companies move forward with confidence through powerful and innovative technology.
        </p>
        <a href="#" class="btn-explore" data-aos="fade-up" data-aos-delay="200">
            Explore what we do
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        <!-- Service Cards -->
        <div class="cards-row">
            <!-- Card 1: Quantitative Trading -->
            <div class="service-card" data-aos="fade-up" data-aos-delay="0">
                <img src="assets/images/card-quant.png" alt="Quantitative Trading">
                <div class="card-label">
                    <p>Quantitative Trading</p>
                </div>
            </div>
            <!-- Card 2: Risk Management -->
            <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                <img src="assets/images/card-risk.png" alt="Risk Management">
                <div class="card-label">
                    <p>Risk Management</p>
                </div>
            </div>
            <!-- Card 3: Research & Analytics -->
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/images/card-research.png" alt="Research &amp; Analytics">
                <div class="card-label">
                    <p>Research &amp; Analytics</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════
     TEAM STATS SECTION
     ═══════════════════════════════════════════════ -->
<section class="stats-section" id="team">
    <div class="stats-inner">
        <div class="row align-items-start">
            <!-- Left Heading -->
            <div class="col-lg-5 col-12 stats-left" data-aos="fade-right">
                <h2 class="stats-heading">A TEAM WHERE <br>EVERY MIND COUNTS</h2>
            </div>
            <!-- Right Description -->
            <div class="col-lg-7 col-12 stats-right" data-aos="fade-left">
                <p class="stats-desc">
                    From seasoned leaders to new recruits, every member of our team helps develop
                    and execute on powerful insights. We bring together brilliant minds to do what
                    others consider impossible.
                </p>
            </div>
        </div>

        <!-- Stats Numbers -->
        <div class="stats-numbers-row" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-item desktop-spacer"></div>
            <div class="stat-item">
                <div class="stat-number">
                    <span class="big" data-target="40" data-suffix="">0</span>
                    <span class="sup">%+</span>
                </div>
                <p class="stat-desc">Team members who hold an advanced degree</p>
            </div>
            <div class="stat-item">
                <div class="stat-number">
                    <span class="stat-prefix">~</span>
                    <span class="big" data-target="270" data-suffix="">0</span>
                </div>
                <p class="stat-desc">PhDs across ~60 fields of study, from aeronautics and atmospheric science to computer engineering</p>
            </div>
            <div class="stat-item">
                <div class="stat-number">
                    <span class="big" data-target="100" data-suffix="">0</span>
                    <span class="sup">+</span>
                </div>
                <p class="stat-desc">Countries represented</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════
     FULL-WIDTH IMAGE SECTION
     ═══════════════════════════════════════════════ -->
<section class="section-fullimg">
    <img src="assets/images/section-img.png" alt="Our Team at Work" loading="lazy">
</section>

<!-- ═══════════════════════════════════════════════
     CAREERS SECTION
     ═══════════════════════════════════════════════ -->
<section class="careers-section" id="careers">
    <div class="careers-inner">
        <!-- Content -->
        <div class="careers-content" data-aos="fade-right">
            <p class="careers-label" style="margin-bottom: 0px;">CAREERS</p>
            <h2 class="careers-title">WORK WITH EXCEPTIONAL TALENT</h2>
            <p class="careers-desc">
                Here, you'll be energized by the people around you. Investment professionals,
                engineers and quantitative researchers come together to learn from each other and
                quickly build extraordinary careers.
            </p>
            <div class="careers-btns">
                <a href="pages/careers.php" class="btn-students">
                    Students &amp; Graduates
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <a href="pages/careers.php" class="btn-professionals">
                    Experienced Professionals
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
        <!-- Image -->
        <div class="careers-img-wrap" data-aos="fade-left">
            <img src="assets/images/careers-img.png" alt="Careers – Exceptional Talent">
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
