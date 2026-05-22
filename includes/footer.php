<!-- Footer -->
<footer class="site-footer">
    <div class="footer-inner">
        <!-- Left: Logo + Newsletter -->
        <div class="footer-brand-col">
            <div class="footer-logo">LOGO</div>
            <p class="footer-tagline">Subscribe to our newsletter to stay up-to-date with the latest.</p>
            <a href="#" class="btn-subscribe">
                Subscribe now
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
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
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Projects</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact-us">Contact us</a></li>
                    <li><a href="#">Blogs</a></li>
                </ul>
            </div>

            <!-- Right: Careers -->
            <div class="footer-links-col">
                <h5 class="footer-col-title">Careers</h5>
                <ul class="footer-link-list">
                    <li><a href="#">Search Career</a></li>
                    <li><a href="#">Careers overview</a></li>
                    <li><a href="#">Experienced roles</a></li>
                    <li><a href="#">Students &amp; graduates</a></li>
                    <li><a href="#">Recruitment process</a></li>
                    <li><a href="#">Talent community</a></li>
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
</body>
</html>
