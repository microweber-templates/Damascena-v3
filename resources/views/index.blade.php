<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/damascena.css') }}?v=1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Damascena">

    <header class="dm-header">
        <div class="container">
            <div class="dm-header-inner">
                <nav class="dm-nav" aria-label="Primary">
                    <module type="menu" id="damascena-header-menu" template="default"/>
                </nav>
                <div class="dm-brand edit" rel="global" field="damascena_logo">
                    <a href="{{ site_url() }}">Damascena</a>
                </div>
                <div class="dm-header-tools">
                    <a href="{{ site_url('admin') }}" aria-label="Account"><i class="mdi mdi-account-outline"></i></a>
                    <a href="{{ site_url('search') }}" aria-label="Search"><i class="mdi mdi-magnify"></i></a>
                    <a href="{{ site_url('checkout') }}" aria-label="Cart"><i class="mdi mdi-bag-personal-outline"></i></a>
                </div>
            </div>
        </div>
    </header>

    <div class="edit main-content" data-layout-container rel="content" field="content">

        <section class="dm-hero">
            <div class="container">
                <div class="dm-hero-row">
                    <div class="dm-hero-copy">
                        <span class="dm-pill">natural product</span>
                        <h1>Biphasic lotion</h1>
                        <a class="dm-btn" href="{{ site_url('shop') }}">Buy now</a>
                    </div>
                    <div class="dm-hero-media">
                        <div class="dm-bottle" role="img" aria-label="Damascena natural cosmetics bottle"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-cats">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-6 col-md-3">
                        <div class="dm-cat">
                            <div class="dm-cat-icon"><i class="mdi mdi-hand-heart-outline"></i></div>
                            <div class="dm-cat-label">Hand Made</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dm-cat">
                            <div class="dm-cat-icon"><i class="mdi mdi-spray-bottle"></i></div>
                            <div class="dm-cat-label">Disinfectants</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dm-cat">
                            <div class="dm-cat-icon"><i class="mdi mdi-weather-sunny"></i></div>
                            <div class="dm-cat-label">Sun protection</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dm-cat">
                            <div class="dm-cat-icon"><i class="mdi mdi-food-apple-outline"></i></div>
                            <div class="dm-cat-label">Food and drinks</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-section dm-products">
            <div class="container">
                <div class="dm-section-head">
                    <h2>Our products</h2>
                    <p>Damascena's natural cosmetics are made from all-natural products without parabens, preservatives and artificial colors.</p>
                </div>
                <module type="shop/products" template="skin-1"/>
            </div>
        </section>

        <section class="dm-section dm-testimonials">
            <div class="container">
                <div class="dm-section-head">
                    <h2>Testimonials</h2>
                </div>
                <module type="testimonials" template="skin-3"/>
            </div>
        </section>

        <section class="dm-section dm-blog">
            <div class="container">
                <div class="dm-section-head">
                    <h2>Blog</h2>
                    <p>Read some of our awesome articles that are helpful and good to inform you about our products.</p>
                </div>
                <module type="posts" template="skin-1"/>
            </div>
        </section>

        <section class="dm-about">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="dm-about-figure">
                            <div class="dm-monogram">
                                <b>DC</b>
                                <span>Damascena Cosmetics</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="dm-about-copy">
                            <h2>Shortly about us</h2>
                            <p>Damascena's natural cosmetics are made from all-natural products without parabens, preservatives and artificial colors. All products are Bulgarian production and are produced in the modern cosmetic enterprise of "Damascena", which is located in the village of Skobelevo, commune Pavel Bania.</p>
                            <p>The essential oils and their derivatives, which are used to make our cosmetic products, are produced in the First Private Rose Factory, founded in 1991, located in the Damascena Ethnographic Complex. All the cosmetic products that we offer you are the result of many years of development, formulation, testing and introduction into production, in accordance with all legal regulations.</p>
                            <p>Using our cosmetic products, you will have healthy, soft and toned skin. The natural ingredients we use help them not to cause allergic reactions and redness, keeping your skin soft, clean and scented throughout the day.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <footer class="dm-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <h4>Fast Links</h4>
                    <module type="menu" id="damascena-footer-menu-1" template="simple"/>
                </div>
                <div class="col-6 col-lg-3">
                    <h4>Useful Links</h4>
                    <module type="menu" id="damascena-footer-menu-2" template="simple"/>
                </div>
                <div class="col-6 col-lg-3">
                    <h4>Contacts</h4>
                    <div class="dm-foot-contact edit" rel="global" field="damascena_footer_contacts">
                        <p>"Shipchenski prohod" Blvd. 115</p>
                        <p>0879 510 391</p>
                        <p><a href="mailto:trade@damascenashop.net">trade@damascenashop.net</a></p>
                        <p><a href="mailto:trade@damascena.net">trade@damascena.net</a></p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <h4>Follow Us</h4>
                    <div class="dm-foot-follow edit" rel="global" field="damascena_footer_follow">
                        <p>Follow our channels in the social networks</p>
                        <div class="dm-socials">
                            <module type="social_links" template="skin-1"/>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dm-newsletter">
                <h3>Subscribe for our newsletter</h3>
                <p>Subscribe now for our newsletter to be always informed about our news.</p>
                <div class="dm-subscribe">
                    <module type="newsletter" template="subscribe-1"/>
                </div>
            </div>

            <div class="dm-copyright edit" rel="global" field="damascena_copyright">
                <span>© All Rights Reserved. Your Website Design</span>
                <span>Website Builder by Microweber</span>
            </div>
        </div>
    </footer>

    <button id="dm-to-top" class="dm-to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('dm-to-top');
            if (toTop) {
                window.addEventListener('scroll', function () {
                    toTop.classList.toggle('is-visible', window.scrollY > 400);
                });
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>
