<?php
// Charge la config en premier
include "config.php";

// ── Canonical dynamique ──
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$canonical = $protocol . '://zcode-digital-solutions.fr' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ── Title / Description par défaut (surchargeable par chaque page) ──
if (!isset($pageTitle)) {
    $pageTitle = 'Z Code Digital Solutions | Création site web Évreux — Normandie';
}
if (!isset($pageDesc)) {
    $pageDesc = 'Développeuse web freelance basée à Évreux en Normandie. Création de sites vitrines et e-commerce sur-mesure pour TPE et artisans. Devis gratuit sous 24h.';
}
if (!isset($pageOgTitle)) {
    $pageOgTitle = 'Z Code Digital Solutions — Création site web Évreux, Normandie';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <!-- Axeptio Cookies Consent -->
    <script>
        window.axeptioSettings = {
            clientId: "6913b271b1b71620d7b06fe3",
            cookiesVersion: "522167da-bea1-46e7-9cb2-3c31b29d4998",
        };

        (function(d, s) {
            var t = d.getElementsByTagName(s)[0],
                e = d.createElement(s);
            e.async = true;
            e.src = "//static.axept.io/sdk.js";
            t.parentNode.insertBefore(e, t);
        })(document, "script");

        void 0 === window._axcb && (window._axcb = []);
        window._axcb.push(function(axeptio) {
            axeptio.on("cookies:complete", function(choices) {
                if (choices.google_analytics) {
                    loadGoogleTagManager();
                }
            });
        });

        function loadGoogleTagManager() {
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-MLDVGRMB');
        }
    </script>
    <!-- End Axeptio -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta name="author" content="Lylia — Z Code Digital Solutions">
    <meta name="robots" content="index, follow">

    <!-- Canonical dynamique -->
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>">

    <!-- Géolocalisation SEO local -->
    <meta name="geo.region" content="FR-27">
    <meta name="geo.placename" content="Évreux, Normandie">
    <meta name="geo.position" content="49.0167;1.1500">
    <meta name="ICBM" content="49.0167, 1.1500">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageOgTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta property="og:image" content="https://zcode-digital-solutions.fr/assets/images/logo-icone.jpg">
    <meta property="og:locale" content="fr_FR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageOgTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta name="twitter:image" content="https://zcode-digital-solutions.fr/assets/images/logo-icone.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo asset('assets/images/logo-icone.jpg'); ?>">

    <!-- Google Fonts : Syne + Inter (nouvelle home) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo asset('assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('assets/css/legal.css'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Schema.org LocalBusiness (SEO local) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Z Code Digital Solutions",
        "description": "Développeuse web freelance basée à Évreux en Normandie. Création de sites vitrines et e-commerce sur-mesure pour TPE et artisans.",
        "url": "https://zcode-digital-solutions.fr",
        "telephone": "+33652826364",
        "email": "contact@zcode-digital-solutions.fr",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Évreux",
            "addressRegion": "Normandie",
            "addressCountry": "FR",
            "postalCode": "27000"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 49.0167,
            "longitude": 1.1500
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
            "opens": "09:00",
            "closes": "18:00"
        },
        "priceRange": "€€",
        "sameAs": [
            "https://www.linkedin.com/in/lylia-fs-1ba92821a/",
            "https://github.com/Antalyax21"
        ]
    }
    </script>

</head>

<body class="<?php echo (is_active('index.php') === 'active') ? 'home-new' : ''; ?>">

    <!-- Navigation -->
    <nav class="nav-minimal">
        <div class="nav-container">
            <a href="<?php echo asset('index.php'); ?>" class="logo">
                <span class="logo-z">Z</span>
                <span class="logo-text">CODE</span>
            </a>

            <div class="nav-links">
                <a href="<?php echo asset('index.php'); ?>" class="nav-link <?php echo is_active('index.php'); ?>">Accueil</a>
                <a href="<?php echo asset('index.php#pourquoi'); ?>" class="nav-link">À propos</a>
                <a href="<?php echo asset('index.php#zc-formules'); ?>" class="nav-link">Formules</a>
                <a href="<?php echo asset('parcours.php'); ?>" class="nav-link <?php echo is_active('parcours.php'); ?>">Qui suis-je ?</a>
                <a href="<?php echo asset('index.php#faq'); ?>" class="nav-link">FAQ</a>
                <a href="<?php echo asset('index.php#contact'); ?>" class="nav-link nav-cta-link">Devis gratuit</a>
            </div>
        </div>
    </nav>