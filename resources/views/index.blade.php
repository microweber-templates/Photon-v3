<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home layout

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/photon.css') }}?v=photon1" type="text/css">
</head>
<body class="Photon">
<div id="site-main">

    <div id="header-cart">
        <module type="shop/cart" template="small" id="header-cart-module"/>
    </div>

    <header id="sidenav" class="active">
        <div id="side-nav-content">
            <div class="edit" rel="global" field="header">
                <a class="photon-brand" href="{{ site_url() }}">
                    <module type="logo" id="logo"/>
                </a>
                <nav id="main-navigation" aria-label="Primary">
                    <module type="menu" name="header_menu" id="main-navigation-menu"/>
                </nav>
                <hr>
                <div class="photon-social">
                    <module type="social_links" id="nav-social-links"/>
                </div>
            </div>
        </div>
        <span id="mobile-menu" aria-label="Menu" role="button" tabindex="0"><span></span><span></span><span></span></span>
    </header>

    <main id="main-content" class="active">
        <div class="edit" rel="content" field="content">
            <div class="main-content-holder fullwidth photon-gallery">
                <module type="posts" template="skin-16" data-hide-paging="true"/>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="edit" rel="global" field="footer">
            <div class="photon-social">
                <module type="social_links" id="footer-social-links"/>
            </div>
            <p id="copyright">&copy; <span>All Rights Reserved.</span></p>
        </div>
    </footer>

</div>

<script>
/* photon-mobile-menu */
(function () {
    var toggle = document.getElementById('mobile-menu');
    var nav = document.getElementById('sidenav');
    if (!toggle || !nav) {
        return;
    }
    toggle.addEventListener('click', function () {
        nav.classList.toggle('active');
    });
})();
</script>

</body>
</html>
