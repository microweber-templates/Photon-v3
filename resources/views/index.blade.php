<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Photon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/photon.css') }}?v=dark1">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Photon">
<div id="site-main">
    <header id="sidenav" class="active">
        <div id="side-nav-content">
            <div class="edit" rel="global" field="header">
                <a class="photon-brand" href="{{ site_url() }}">Photon</a>
                <module type="menu" name="header_menu" id="main-navigation"/>
                <hr>
                <module type="social_links" id="nav-social-links"/>
            </div>
            <div id="copyright">&copy; {{ date('Y') }} Photon. All rights reserved.</div>
        </div>
        <span id="mobile-menu"><span></span><span></span><span></span></span>
    </header>

    <main id="main-content" class="active">
        <div class="edit" rel="content" field="content">
            <section class="photon-hero">
                <span class="kicker">Photography &amp; Portfolio</span>
                <h1>Captured<br>Moments</h1>
                <p>A clean, modern portfolio for photographers. Showcase your galleries, tell the story behind each shot and let your work speak in full-bleed dark elegance.</p>
            </section>

            <section class="photon-gallery">
                <a class="photon-tile t1" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Golden Hour</h3>
                        <span class="description">Landscapes at the edge of the day.</span>
                    </span>
                </a>
                <a class="photon-tile t2" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Portraits</h3>
                        <span class="description">Faces, character and quiet detail.</span>
                    </span>
                </a>
                <a class="photon-tile t3" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Urban</h3>
                        <span class="description">Lines, light and the living city.</span>
                    </span>
                </a>
                <a class="photon-tile t4" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Studio</h3>
                        <span class="description">Controlled light, deliberate frames.</span>
                    </span>
                </a>
                <a class="photon-tile t5" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Nature</h3>
                        <span class="description">Texture, season and the wild.</span>
                    </span>
                </a>
                <a class="photon-tile t6" href="#">
                    <span class="bgimg"></span>
                    <span class="caption">
                        <h3>Travel</h3>
                        <span class="description">Places that stay with you.</span>
                    </span>
                </a>
            </section>
        </div>

        <footer class="edit photon-footer" rel="global" field="footer">
            <nav class="photon-footer-nav">
                <a href="{{ site_url() }}">Home</a>
                <a href="{{ site_url() }}">Portfolio</a>
                <a href="{{ site_url() }}">Blog</a>
                <a href="{{ site_url() }}">Contact</a>
            </nav>
            <div class="photon-socials">
                <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                <a href="https://instagram.com/" aria-label="Instagram"><i class="mdi mdi-instagram"></i></a>
                <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                <a href="https://youtube.com/" aria-label="YouTube"><i class="mdi mdi-youtube"></i></a>
            </div>
            <p class="copy">Photon &mdash; crafted with Microweber.</p>
        </footer>
    </main>
</div>

<script>
    (function () {
        var sidenav = document.getElementById('sidenav');
        var main = document.getElementById('main-content');
        var toggle = document.getElementById('mobile-menu');
        if (sidenav && window.innerWidth <= 769) {
            sidenav.classList.remove('active');
        }
        if (main) {
            setTimeout(function () { main.classList.add('active'); }, 50);
        }
        if (toggle && sidenav) {
            toggle.addEventListener('click', function () {
                sidenav.classList.toggle('active');
            });
        }
        document.addEventListener('click', function (event) {
            if (window.innerWidth > 769) { return; }
            if (!sidenav || !sidenav.classList.contains('active')) { return; }
            if (sidenav.contains(event.target)) { return; }
            sidenav.classList.remove('active');
        });
    })();
</script>
</body>
</html>
