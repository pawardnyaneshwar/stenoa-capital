<?php
$current_page = isset($current_page) ? $current_page : 'home';
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark site-navbar fixed-top" id="mainNavbar">
    <div class="container-fluid px-0" style="max-width:1440px;margin:0 auto;">
        <a class="navbar-brand logo-text" href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Logo</a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse my-3" id="navbarContent">
            <ul class="navbar-nav mx-auto gap-nav">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'home' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'about' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>pages/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Strategies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Technology</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'careers' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>pages/careers.php">Careers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Insights</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>pages/contact.php">Contact</a>
                </li>
            </ul>
            <div class="navbar-cta">
                <a href="#" class="btn-join-us">
                    Join Us
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</nav>
