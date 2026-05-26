<?php
$page_title   = 'Careers – TradeFirm';
$current_page = 'careers';
$base_path    = '';
$extra_css    = [
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    'assets/css/careers.css'
];
$extra_js     = [
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    'assets/js/careers.js'
];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- ===================================================
     HERO SECTION
     =================================================== -->
<section class="careers-hero">
    <div class="careers-hero-content careers-container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-11 col-12 text-center">
                <h1 class="careers-hero-title">JOIN THE TEAM CHANGING THE GAME IN TECH QUANT</h1>
                <p class="careers-hero-subtitle">We don't just follow markets—we build the algorithms that navigate them. If you thrive on complex challenges and high-performance collaboration, you belong here.</p>
                <div class="careers-hero-btns d-flex flex-wrap gap-2 justify-content-center">
                    <a href="#" class="btn-career btn-career-early d-inline-flex align-items-center gap-2">
                        Early Careers
                       <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                            <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="white" stroke="white" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="#" class="btn-career btn-career-professional d-inline-flex align-items-center gap-2">
                        Professional Roles
                        <svg class="au-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                            <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="white" stroke="white" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Mosaic -->
    <div class="careers-gallery-mosaic">
        <div class="gallery-img gallery-img--tl">
            <img src="assets/images/career-gallery-1.jpg" alt="Team collaboration at Tech Quant">
        </div>
        <div class="gallery-img gallery-img--cl">
            <img src="assets/images/career-gallery-3.jpg" alt="Office culture and inclusion">
        </div>
        <div class="gallery-img gallery-img--tr">
            <img src="assets/images/career-gallery-2.jpg" alt="Team meeting and brainstorming">
        </div>
        <div class="gallery-img gallery-img--cr">
            <img src="assets/images/career-gallery-4.jpg" alt="Innovation and technology">
        </div>
    </div>
</section>


<!-- ===================================================
     WHY WORK WITH US
     =================================================== -->
<section class="careers-why">
    <div class="careers-why-inner">
        <h2 class="careers-why-heading">WHY WORK WITH US</h2>

        <div style="position: relative;">
            <div class="careers-why-cards-wrapper swiper">
            <div class="careers-why-cards swiper-wrapper" id="whyCardsTrack">
                <!-- Card 1 -->
                <div class="careers-why-card swiper-slide">
                    <div class="careers-why-icon">
                        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="26" cy="26" r="26" fill="#78A747"/>
                            <path d="M24.364 29.1924L33.5564 20L34.9706 21.4142L24.364 32.0208L18 25.6569L19.4142 24.2427L24.364 29.1924Z" fill="white"/>
                        </svg>
                    </div>
                    <div class="careers-why-card-content">
                        <h3 class="careers-why-card-title">UNCAPPED PERFORMANCE INCENTIVES</h3>
                        <p class="careers-why-card-text">We don't just follow markets—we build the algorithms that navigate them. If you thrive on complex challenges and high-performance collaboration, you belong here.</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="careers-why-card swiper-slide">
                    <div class="careers-why-icon">
                        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="26" cy="26" r="26" fill="#78A747"/>
                            <path d="M24.364 29.1924L33.5564 20L34.9706 21.4142L24.364 32.0208L18 25.6569L19.4142 24.2427L24.364 29.1924Z" fill="white"/>
                        </svg>
                    </div>
                    <div class="careers-why-card-content">
                        <h3 class="careers-why-card-title">UNCAPPED PERFORMANCE INCENTIVES</h3>
                        <p class="careers-why-card-text">We don't just follow markets—we build the algorithms that navigate them. If you thrive on complex challenges and high-performance collaboration, you belong here.</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="careers-why-card swiper-slide">
                    <div class="careers-why-icon">
                        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="26" cy="26" r="26" fill="#78A747"/>
                            <path d="M24.364 29.1924L33.5564 20L34.9706 21.4142L24.364 32.0208L18 25.6569L19.4142 24.2427L24.364 29.1924Z" fill="white"/>
                        </svg>
                    </div>
                    <div class="careers-why-card-content">
                        <h3 class="careers-why-card-title">UNCAPPED PERFORMANCE INCENTIVES</h3>
                        <p class="careers-why-card-text">We don't just follow markets—we build the algorithms that navigate them. If you thrive on complex challenges and high-performance collaboration, you belong here.</p>
                    </div>
                </div>
                 <div class="careers-why-card swiper-slide">
                    <div class="careers-why-icon">
                        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="26" cy="26" r="26" fill="#78A747"/>
                            <path d="M24.364 29.1924L33.5564 20L34.9706 21.4142L24.364 32.0208L18 25.6569L19.4142 24.2427L24.364 29.1924Z" fill="white"/>
                        </svg>
                    </div>
                    <div class="careers-why-card-content">
                        <h3 class="careers-why-card-title">UNCAPPED PERFORMANCE INCENTIVES</h3>
                        <p class="careers-why-card-text">We don't just follow markets—we build the algorithms that navigate them. If you thrive on complex challenges and high-performance collaboration, you belong here.</p>
                    </div>
                </div>
            </div><!-- /.careers-why-cards -->
            </div><!-- /.careers-why-cards-wrapper swiper -->

            <!-- Navigation Arrows -->
            <div class="careers-why-nav">
                <button class="why-nav-btn why-nav-prev" id="whyPrev" aria-label="Previous slide">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="48" height="48" rx="24" fill="#659142"/>
                        <path d="M22.8284 24.364L27.7782 29.3137L26.364 30.7279L20 24.364L26.364 18L27.7782 19.4142L22.8284 24.364Z" fill="white"/>
                    </svg>
                </button>
                <button class="why-nav-btn why-nav-next" id="whyNext" aria-label="Next slide">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="48" height="48" rx="24" fill="#659142"/>
                        <g transform="rotate(180 24 24)">
                            <path d="M22.8284 24.364L27.7782 29.3137L26.364 30.7279L20 24.364L26.364 18L27.7782 19.4142L22.8284 24.364Z" fill="white"/>
                        </g>
                    </svg>
                </button>
            </div><!-- /.careers-why-nav -->
        </div><!-- /.relative wrapper -->
    </div>
</section>


<!-- ===================================================
     CULTURE, VALUES, AND INCLUSION
     =================================================== -->
<section class="careers-culture">
    <div class="careers-container">
        <div class="row">
            <div class="col-xl-7 col-lg-9 col-12">
                <h2 class="careers-culture-heading">CULTURE, VALUES, AND INCLUSION</h2>
                <p class="careers-culture-text">We build trust, collaboration, and leadership through continuous learning and growth. It's no surprise most Codify are proud to work here.</p>
            </div>
        </div>
    </div>
    <div class="careers-culture-image">
        <img src="assets/images/career-culture.jpg" alt="Culture, values and inclusion at Tech Quant">
    </div>
</section>


<!-- ===================================================
     SEARCH JOBS
     =================================================== -->
<section class="careers-search" id="searchJobs">
    <div class="careers-container">

        <!-- Section Header -->
        <div class="careers-search-header">
            <h2 class="careers-search-heading">SEARCH JOBS</h2>
            <p class="careers-search-tagline">Choose a job you love and you will never have to work a day in your life.</p>
        </div>

        <!-- Search Bar Row -->
        <div class="careers-search-bar-row d-flex flex-wrap align-items-end gap-3 md:gap-0">
            <div class="careers-search-input-wrap flex-grow-1">
                <input type="text" class="careers-search-input" placeholder="Search jobs" id="jobSearchInput">
            </div>
            <button class="btn-careers-search-submit" id="jobSearchBtn">Search</button>
            <div class="careers-sort-wrap gap-2 careers-sort-spacing">
                <span class="careers-sort-label">SORT BY</span>
                <div class="careers-sort-select-wrap">
                    <select class="careers-sort-select" id="jobSortSelect">
                        <option>Most relevant</option>
                        <option>Newest</option>
                        <option>Oldest</option>
                    </select>
                    <svg class="careers-sort-arrow" width="13" height="8" viewBox="0 0 12.7279 7.77822" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.36391 4.94972L11.3137 0L12.7279 1.41421L6.36391 7.77822L0 1.41421L1.41421 0L6.36391 4.94972Z" fill="black"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Main Content: Sidebar + Listings -->
        <div class="row g-0 careers-search-body">

            <!-- ---- LEFT SIDEBAR ---- -->
            <div class="col-xl-3 col-lg-3 col-md-12 careers-sidebar">

                <!-- GET MATCHED Box -->
                <!-- <div class="sidebar-matched-box">
                    <p class="sidebar-matched-tag">Recommended</p>
                    <h3 class="sidebar-matched-title">GET MATCHED!</h3>
                    <p class="sidebar-matched-text">Upload your resume and see jobs that match your skills and experience</p>
                    <button class="btn-sidebar-resume d-flex align-items-center justify-content-center w-100">
                        SEARCH WITH RESUME
                    </button>
                </div> -->

                <!-- Refine Search Heading -->
                <h4 class="sidebar-refine-heading">Refine your search</h4>

                <!-- Filter Dropdowns -->
                <div class="sidebar-filters">
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterCountry" aria-expanded="false">
                            <span>Country/Region</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterCountry">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="c1"><label class="form-check-label" for="c1">United States</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="c2"><label class="form-check-label" for="c2">United Kingdom</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="c3"><label class="form-check-label" for="c3">Canada</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterCity" aria-expanded="false">
                            <span>City</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterCity">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="city1"><label class="form-check-label" for="city1">New York</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="city2"><label class="form-check-label" for="city2">London</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="city3"><label class="form-check-label" for="city3">Toronto</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterCategory" aria-expanded="false">
                            <span>Category</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterCategory">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="cat1"><label class="form-check-label" for="cat1">Technology</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="cat2"><label class="form-check-label" for="cat2">Finance</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="cat3"><label class="form-check-label" for="cat3">Marketing</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterCompany" aria-expanded="false">
                            <span>Company</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterCompany">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="comp1"><label class="form-check-label" for="comp1">Codify Vantage</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="comp2"><label class="form-check-label" for="comp2">Tech Innovators</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="comp3"><label class="form-check-label" for="comp3">Green Solutions</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterJobType" aria-expanded="false">
                            <span>Job Type</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterJobType">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="jt1"><label class="form-check-label" for="jt1">Full-time</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="jt2"><label class="form-check-label" for="jt2">Part-time</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="jt3"><label class="form-check-label" for="jt3">Contract</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-filter-item">
                        <button class="sidebar-filter-btn d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#filterEmpType" aria-expanded="false">
                            <span>Employment Type</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6V0H8V6H14V8H8V14H6V8H0V6H6Z" fill="black"/>
                            </svg>
                        </button>
                        <div class="collapse" id="filterEmpType">
                            <div class="sidebar-filter-options p-2">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="et1"><label class="form-check-label" for="et1">Permanent</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="et2"><label class="form-check-label" for="et2">Temporary</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="et3"><label class="form-check-label" for="et3">Internship</label></div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.sidebar-filters -->

                <!-- Get Notified Box -->
                <div class="sidebar-notify-box">
                    <h4 class="sidebar-notify-heading">Get Notified For Similar Jobs</h4>
                    <p class="sidebar-notify-note">NOTE: Use refine search filters above to get better job alerts</p>
                    <div class="sidebar-notify-field">
                        <label class="sidebar-field-label" for="notifyEmail">Email Address</label>
                        <input type="email" class="sidebar-field-input" id="notifyEmail" placeholder="Enter email address">
                    </div>
                    <div class="sidebar-notify-field">
                        <label class="sidebar-field-label" for="notifyFreq">You'll get emails</label>
                        <div class="sidebar-freq-select-wrap">
                            <select class="sidebar-freq-select" id="notifyFreq">
                                <option>Weekly</option>
                                <option>Daily</option>
                                <option>Monthly</option>
                            </select>
                            <svg class="sidebar-freq-arrow" width="13" height="8" viewBox="0 0 12.7279 7.77822" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.36391 4.94972L11.3137 0L12.7279 1.41421L6.36391 7.77822L0 1.41421L1.41421 0L6.36391 4.94972Z" fill="rgba(0,0,0,0.48)"/>
                            </svg>
                        </div>
                    </div>
                    <button class="btn-create-alert d-flex align-items-center justify-content-center gap-2 w-100">
                        Create job alert
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="white" stroke="white" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div><!-- /.sidebar-notify-box -->

            </div><!-- /.col careers-sidebar -->

            <!-- ---- JOB LISTINGS ---- -->
            <div class="col-xl-9 col-lg-9 col-md-12 careers-listings">

                <!-- Job Card 1 -->
                <div class="job-card">
                    <div class="job-card-inner d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                        <div class="job-card-body flex-grow-1">
                            <h3 class="job-card-title">Senior Analyst - Codify Vantage</h3>
                            <div class="job-card-meta d-flex align-items-center gap-2 mb-3">
                                <svg width="18" height="22" viewBox="0 0 18 21.7279" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18.8995L13.9497 13.9497C16.6834 11.2161 16.6834 6.78392 13.9497 4.05025C11.2161 1.31658 6.78392 1.31658 4.05025 4.05025C1.31658 6.78392 1.31658 11.2161 4.05025 13.9497L9 18.8995ZM9 21.7279L2.63604 15.364C-0.87868 11.8492 -0.87868 6.15076 2.63604 2.63604C6.15076 -0.87868 11.8492 -0.87868 15.364 2.63604C18.8787 6.15076 18.8787 11.8492 15.364 15.364L9 21.7279ZM9 11C10.1046 11 11 10.1046 11 9C11 7.89543 10.1046 7 9 7C7.8954 7 7 7.89543 7 9C7 10.1046 7.8954 11 9 11ZM9 13C6.79086 13 5 11.2091 5 9C5 6.79086 6.79086 5 9 5C11.2091 5 13 6.79086 13 9C13 11.2091 11.2091 13 9 13Z" fill="black"/>
                                </svg>
                                <span class="job-card-location">Available in 2 locations</span>
                            </div>
                            <p class="job-card-desc">We are looking for a Senior Analyst – BCG Vantage to join our dynamic healthcare practice. In this role, you will leverage your healthcare expertise to deliver impactful insights and analysis, contributing to client success and commercialization efforts. Join us in driving transformation in the healthcare sector!</p>
                        </div>
                        <div class="job-card-action flex-shrink-0">
                            <a href="#" class="btn-apply-now d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#applyModal">
                                Apply now
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div><!-- /.job-card -->

                <!-- Job Card 2 -->
                <div class="job-card">
                    <div class="job-card-inner d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                        <div class="job-card-body flex-grow-1">
                            <h3 class="job-card-title">Marketing Specialist - Tech Innovators</h3>
                            <div class="job-card-meta d-flex align-items-center gap-2 mb-3">
                                <svg width="18" height="22" viewBox="0 0 18 21.7279" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18.8995L13.9497 13.9497C16.6834 11.2161 16.6834 6.78392 13.9497 4.05025C11.2161 1.31658 6.78392 1.31658 4.05025 4.05025C1.31658 6.78392 1.31658 11.2161 4.05025 13.9497L9 18.8995ZM9 21.7279L2.63604 15.364C-0.87868 11.8492 -0.87868 6.15076 2.63604 2.63604C6.15076 -0.87868 11.8492 -0.87868 15.364 2.63604C18.8787 6.15076 18.8787 11.8492 15.364 15.364L9 21.7279ZM9 11C10.1046 11 11 10.1046 11 9C11 7.89543 10.1046 7 9 7C7.8954 7 7 7.89543 7 9C7 10.1046 7.8954 11 9 11ZM9 13C6.79086 13 5 11.2091 5 9C5 6.79086 6.79086 5 9 5C11.2091 5 13 6.79086 13 9C13 11.2091 11.2091 13 9 13Z" fill="black"/>
                                </svg>
                                <span class="job-card-location">Remote position available</span>
                            </div>
                            <p class="job-card-desc">Tech Innovators is seeking a creative Marketing Specialist. You will be responsible for developing and executing marketing strategies that enhance brand visibility and customer engagement. If you have a passion for technology and storytelling, we want to hear from you!</p>
                        </div>
                        <div class="job-card-action flex-shrink-0">
                            <a href="#" class="btn-apply-now d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#applyModal">
                                Apply now
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div><!-- /.job-card -->

                <!-- Job Card 3 -->
                <div class="job-card">
                    <div class="job-card-inner d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                        <div class="job-card-body flex-grow-1">
                            <h3 class="job-card-title">Project Manager - Green Solutions</h3>
                            <div class="job-card-meta d-flex align-items-center gap-2 mb-3">
                                <svg width="18" height="22" viewBox="0 0 18 21.7279" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18.8995L13.9497 13.9497C16.6834 11.2161 16.6834 6.78392 13.9497 4.05025C11.2161 1.31658 6.78392 1.31658 4.05025 4.05025C1.31658 6.78392 1.31658 11.2161 4.05025 13.9497L9 18.8995ZM9 21.7279L2.63604 15.364C-0.87868 11.8492 -0.87868 6.15076 2.63604 2.63604C6.15076 -0.87868 11.8492 -0.87868 15.364 2.63604C18.8787 6.15076 18.8787 11.8492 15.364 15.364L9 21.7279ZM9 11C10.1046 11 11 10.1046 11 9C11 7.89543 10.1046 7 9 7C7.8954 7 7 7.89543 7 9C7 10.1046 7.8954 11 9 11ZM9 13C6.79086 13 5 11.2091 5 9C5 6.79086 6.79086 5 9 5C11.2091 5 13 6.79086 13 9C13 11.2091 11.2091 13 9 13Z" fill="black"/>
                                </svg>
                                <span class="job-card-location">Available in 3 regions</span>
                            </div>
                            <p class="job-card-desc">Green Solutions is on the lookout for a Project Manager to oversee sustainability projects. Your role will include coordinating project timelines, managing resources, and ensuring client satisfaction. Join us to make a tangible difference in the environment!</p>
                        </div>
                        <div class="job-card-action flex-shrink-0">
                            <a href="#" class="btn-apply-now d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#applyModal">
                                Apply now
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div><!-- /.job-card -->

                <!-- Job Card 4 -->
                <div class="job-card">
                    <div class="job-card-inner d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                        <div class="job-card-body flex-grow-1">
                            <h3 class="job-card-title">Data Scientist - Fintech Innovations</h3>
                            <div class="job-card-meta d-flex align-items-center gap-2 mb-3">
                                <svg width="18" height="22" viewBox="0 0 18 21.7279" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18.8995L13.9497 13.9497C16.6834 11.2161 16.6834 6.78392 13.9497 4.05025C11.2161 1.31658 6.78392 1.31658 4.05025 4.05025C1.31658 6.78392 1.31658 11.2161 4.05025 13.9497L9 18.8995ZM9 21.7279L2.63604 15.364C-0.87868 11.8492 -0.87868 6.15076 2.63604 2.63604C6.15076 -0.87868 11.8492 -0.87868 15.364 2.63604C18.8787 6.15076 18.8787 11.8492 15.364 15.364L9 21.7279ZM9 11C10.1046 11 11 10.1046 11 9C11 7.89543 10.1046 7 9 7C7.8954 7 7 7.89543 7 9C7 10.1046 7.8954 11 9 11ZM9 13C6.79086 13 5 11.2091 5 9C5 6.79086 6.79086 5 9 5C11.2091 5 13 6.79086 13 9C13 11.2091 11.2091 13 9 13Z" fill="black"/>
                                </svg>
                                <span class="job-card-location">Hybrid work environment</span>
                            </div>
                            <p class="job-card-desc">Fintech Innovations seeks a Data Scientist to analyze complex datasets and provide actionable insights to drive decision-making. You will work closely with cross-functional teams to deliver innovative solutions in the financial sector. Be a part of our visionary team!</p>
                        </div>
                        <div class="job-card-action flex-shrink-0">
                            <a href="#" class="btn-apply-now d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#applyModal">
                                Apply now
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div><!-- /.job-card -->

                <!-- Pagination -->
                <!-- <div class="careers-pagination d-flex align-items-center gap-2 mt-4">
                    <a href="#" class="pagination-item pagination-item--active">1</a>
                    <a href="#" class="pagination-item">2</a>
                    <a href="#" class="pagination-item">3</a>
                    <a href="#" class="pagination-item">4</a>
                </div> -->

            </div><!-- /.col careers-listings -->

        </div><!-- /.row careers-search-body -->
    </div><!-- /.careers-container -->
</section>
<!-- Premium Apply Now Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content au-modal-premium">
            
            <div class="row g-0">
                <!-- Left Side: Image / Branding -->
                <div class="col-md-5 d-none d-md-block position-relative" style="background-color: #000; overflow: hidden;">
                    <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/about-images/hero-left.png" alt="Join our team" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                    <div class="position-absolute bottom-0 start-0 w-100 p-4">
                        <h3 class="text-white mb-2" style="font-family: var(--font-display); font-size: 28px; line-height: 1.2;">BUILD YOUR<br><span style="color: var(--color-primary-green);">FUTURE</span></h3>
                        <p class="text-white-50 mb-0" style="font-size: 14px;">Join a team of driven innovators.</p>
                    </div>
                </div>
                
                <!-- Right Side: Form -->
                <div class="col-md-7 p-4 position-relative">
                    
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="modal-title" id="applyModalLabel" style="font-family: var(--font-display); font-size: 28px; font-weight: 600; text-transform: uppercase; color: var(--color-primary-green);">Apply Now</h5>
                            <p class="text-muted mb-0" style="font-size: 13px;">Fill out the form below and we'll be in touch shortly.</p>
                        </div>
                        <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <form id="applyForm" enctype="multipart/form-data">
                        <input type="hidden" name="job_title" id="applyJobTitle" value="">
                        <!-- Floating Label Inputs -->
                        <div class="form-floating mb-2">
                            <input type="text" class="form-control au-premium-input py-2" id="applyName" name="name" placeholder="Full Name" required>
                            <label for="applyName">Full Name</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="email" class="form-control au-premium-input py-2" id="applyEmail" name="email" placeholder="Email Address" required>
                            <label for="applyEmail">Email Address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control au-premium-input py-2" id="applyPhone" name="phone" placeholder="Contact Number" required>
                            <label for="applyPhone">Contact Number</label>
                        </div>
                        
                        <!-- Custom File Upload -->
                        <div class="mb-4">
                            <label for="applyResume" class="form-label mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #555;">Resume / CV</label>
                            <input type="file" class="form-control au-premium-file py-1" id="applyResume" name="resume" accept=".pdf,.doc,.docx" required>
                            <div class="form-text mt-1" style="font-size: 11px;">Accepted formats: PDF, DOCX (Max 5MB)</div>
                        </div>
                        
                        <div class="d-grid mt-2">
                            <button type="submit" class="btn-careers-search-submit d-flex justify-content-center align-items-center w-100 gap-2" id="btnSubmitApply" style="border: none;">
                                <span id="applyBtnText" class="me-2">Submit Application</span>
                                <span class="spinner-border spinner-border-sm d-none" id="applyLoader" role="status" aria-hidden="true"></span>
                                <svg class="au-icon" id="applyBtnIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                                    <path d="M15.6363 5.13623C15.7688 5.13631 15.8961 5.18902 15.9898 5.28271L22.3531 11.647C22.4469 11.7407 22.4996 11.8679 22.4996 12.0005C22.4995 12.133 22.4468 12.2603 22.3531 12.354L15.9898 18.7173C15.8961 18.811 15.7688 18.8637 15.6363 18.8638C15.5037 18.8638 15.3766 18.8111 15.2828 18.7173L13.8678 17.3032C13.6729 17.108 13.6728 16.7913 13.8678 16.5962L16.9644 13.5005H1.9996C1.72365 13.5004 1.49981 13.2764 1.4996 13.0005V11.0005C1.49959 10.8679 1.5524 10.7407 1.64608 10.647C1.73985 10.5532 1.86699 10.5005 1.9996 10.5005H16.9644L13.8678 7.40381C13.6729 7.20858 13.6728 6.89194 13.8678 6.69678L15.2828 5.28271L15.359 5.22021C15.4405 5.16596 15.537 5.13623 15.6363 5.13623Z" fill="currentColor" stroke="currentColor" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        <div id="applyMessage" class="mt-3 text-center" style="display: none; font-weight: 500; font-size: 14px;"></div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
