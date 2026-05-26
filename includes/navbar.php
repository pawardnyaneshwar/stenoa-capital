<?php
$current_page = isset($current_page) ? $current_page : 'home';
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark site-navbar fixed-top" id="mainNavbar">
    <div class="container-fluid px-0" style="max-width:1440px;margin:0 auto;">
        <a class="navbar-brand logo-text" href="<?php echo isset($base_path) ? $base_path : ''; ?>./">Logo</a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse my-3" id="navbarContent">
            <ul class="navbar-nav mx-auto gap-nav">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'home' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>./">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'about' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>about-us">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'careers' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>careers">Careers</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>" href="<?php echo isset($base_path) ? $base_path : ''; ?>contact-us">Contact</a>
                </li>
            </ul>
            <div class="navbar-cta">
                <a href="#" class="btn-join-us">
                    Join Us
                     <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</nav>
