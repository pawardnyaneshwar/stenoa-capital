<!-- Footer -->
<footer class="site-footer">
    <div class="footer-inner">
        <!-- Left: Logo + Newsletter -->
        <div class="footer-brand-col">
            <div class="footer-logo">LOGO</div>
            <p class="footer-tagline">Subscribe to our newsletter to stay up-to-date with the latest.</p>
            <a href="#" class="btn-subscribe">
                Subscribe now
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.0713 4.42908C19.3474 4.42913 19.5713 4.65297 19.5713 4.92908V13.9291C19.5713 14.2052 19.3474 14.429 19.0713 14.4291H17.0713C16.7952 14.4291 16.5713 14.2052 16.5713 13.9291V9.55017L5.98927 20.1322C5.79402 20.3272 5.47744 20.3273 5.28224 20.1322L3.86817 18.7181C3.77444 18.6244 3.72175 18.4972 3.72169 18.3646C3.72169 18.2321 3.77447 18.1049 3.86817 18.0111L14.4502 7.42908H10.0713C9.79516 7.42908 9.5713 7.20522 9.5713 6.92908V4.92908C9.5713 4.65294 9.79516 4.42908 10.0713 4.42908H19.0713Z" fill="white" stroke="white" stroke-linejoin="round"/>
                </svg>`
            </a>
        </div>

        <!-- Center/Right: Links Columns Wrapper -->
        <div class="footer-links-wrapper">
            <!-- Center: Quick Links -->
            <div class="footer-links-col">
                <h5 class="footer-col-title">Quick links</h5>
                <ul class="footer-link-list">
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>./">Home</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>about-us">About us</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>careers">Careers</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact-us">Contact us</a></li>
                    <!-- <li><a href="#">Blogs</a></li> -->
                </ul>
            </div>

            <!-- Right: Careers -->
            <div class="footer-links-col">
                <h5 class="footer-col-title">Careers</h5>
                <ul class="footer-link-list">
                    <li><a href="#">Search Career</a></li>
                    <li><a href="#">Careers overview</a></li>
                    <!-- <li><a href="#">Experienced roles</a></li>
                    <li><a href="#">Students &amp; graduates</a></li>
                    <li><a href="#">Recruitment process</a></li>
                    <li><a href="#">Talent community</a></li> -->
                </ul>
            </div>
        </div>

        <!-- Footer Social Icons (right side) -->
        <div class="footer-img-col">
            <div class="footer-social-links">
                <a href="https://www.linkedin.com" target="_blank" class="social-link" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="https://www.instagram.com" target="_blank" class="social-link" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com" target="_blank" class="social-link" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.youtube.com" target="_blank" class="social-link" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Divider -->
    <div class="footer-divider"></div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <p class="footer-copy">&copy; 2025. All rights reserved.</p>
        <div class="footer-legal-links">
            <a href="#">Terms and Conditions</a>
            <a href="#">Privacy Policy</a>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {
    /* AOS Init */
    AOS.init({ duration: 800, once: true, offset: 80 });

    /* Sticky Navbar */
    $(window).on('scroll', function () {
        if ($(this).scrollTop() > 50) {
            $('#mainNavbar').addClass('scrolled');
        } else {
            $('#mainNavbar').removeClass('scrolled');
        }
    });

    /* Smooth Scroll */
    $('a[href^="#"]').on('click', function (e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({ scrollTop: target.offset().top - 85 }, 600);
        }
    });

    /* Counter Animation */
    function animateCounter($el) {
        var target    = parseFloat($el.data('target'));
        var prefix    = $el.data('prefix') || '';
        var suffix    = $el.data('suffix') || '';
        var decimals  = $el.data('decimals') || 0;
        var duration  = 1800;
        var step      = 16;
        var steps     = duration / step;
        var increment = target / steps;
        var current   = 0;
        var timer = setInterval(function () {
            current += increment;
            if (current >= target) { current = target; clearInterval(timer); }
            $el.text(prefix + current.toFixed(decimals) + suffix);
        }, step);
    }

    var countersAnimated = false;
    function checkCounters() {
        if (countersAnimated) return;
        var $section = $('.stats-section');
        if (!$section.length) return;
        if ($(window).scrollTop() + $(window).height() > $section.offset().top + 100) {
            countersAnimated = true;
            $('[data-target]').each(function () { animateCounter($(this)); });
        }
    }
    $(window).on('scroll', checkCounters);
    checkCounters();

    /* Mobile Menu Close on Link Click */
    $('.navbar-nav .nav-link').on('click', function () {
        if ($('#navbarContent').hasClass('show')) { $('.navbar-toggler').trigger('click'); }
    });

    /* Ticker pause on hover */
    $('.ticker-track').on('mouseenter', function () {
        $(this).css('animation-play-state', 'paused');
    }).on('mouseleave', function () {
        $(this).css('animation-play-state', 'running');
    });
});
</script>
<?php if (isset($extra_js)): ?>
    <?php foreach ($extra_js as $js_file): ?>
        <script src="<?php echo $js_file; ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
