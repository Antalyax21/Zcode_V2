<?php
include '../includes/header.php';
?>

<body class="bg-dark text-light">
    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center justify-content-center text-center position-relative">
        <div class="hero-overlay"></div>
        <div class="container position-relative z-index-2">
            <div class="hero-content">
                <h1 class="display-3 mb-4 text-gradient">Mentions Légales</h1>
                <p class="lead mb-4">Informations légales et réglementaires</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Éditeur du site -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-user-edit me-2"></i>Éditeur du site
                    </h2>
                    <div class="content-box">
                        <p class="mb-2"><strong>Franchet Sioua Lylia | Code z Digital Solutions</strong> – Développeuse Fullstack</p>
                        <p class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            Email : <a href="mailto:Code.z27@hotmail.com" class="neon-link">Contact@zcode-digital-solutions</a>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            Téléphone : 06 52 82 63 64
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Adresse : France
                        </p>

                        <p class="mb-0">
                            <i class="fas fa-id-card me-2"></i>
                            Siret : 94127800400010
                        </p>
                    </div>
                </section>

                <!-- Directeur de la publication -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-user-tie me-2"></i>Directeur de la publication
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">Franchet Sioua Lylia | Code z Digital Solutions</p>
                    </div>
                </section>

                <!-- Hébergement -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-server me-2"></i>Hébergement
                    </h2>
                    <div class="content-box">
                        <p class="mb-2">Le site est hébergé par <strong>OVH</strong></p>
                        <p class="mb-2">Adresse : 2, rue Kellermann, 59100 Roubaix </p>
                        <p class="mb-0">Téléphone : 1007</p>
                    </div>
                </section>

                <!-- Propriété intellectuelle -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-copyright me-2"></i>Propriété intellectuelle
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">L'ensemble du contenu présent sur ce site (textes, images, logos, vidéos, code source) est la propriété de Lylia Franchet Sioua. Toute reproduction, diffusion ou modification, totale ou partielle, est interdite sans autorisation écrite préalable.</p>
                    </div>
                </section>

                <!-- Responsabilité -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-shield-alt me-2"></i>Responsabilité
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">Les informations diffusées sur ce site sont fournies à titre informatif. L'éditeur ne peut être tenu responsable des erreurs ou omissions dans le contenu, ni de l'utilisation qui pourrait en être faite.</p>
                    </div>
                </section>

                <!-- Cookies -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-cookie-bite me-2"></i>Cookies
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">Le site n'utilise pas de cookies à des fins publicitaires ou de suivi. Seuls des cookies strictement nécessaires au fonctionnement du site peuvent être utilisés, par exemple pour la gestion du formulaire de contact.</p>
                    </div>
                </section>

                <!-- Données personnelles -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-user-shield me-2"></i>Données personnelles
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">Les informations recueillies via le formulaire de contact (nom, email, message) sont uniquement utilisées pour répondre à vos demandes. Elles ne sont ni vendues, ni transmises à des tiers, et sont conservées uniquement le temps nécessaire au traitement de votre demande. Conformément à la réglementation RGPD, vous pouvez demander l'accès, la modification ou la suppression de vos données à tout moment via l'email <a href="mailto:Code.z27@hotmail.com" class="neon-link">Contact@zcode-digital-solutions.fr</a>.</p>
                    </div>
                </section>

                <!-- Litiges -->
                <section class="glass-card p-4 mb-4">
                    <h2 class="text-gradient mb-3">
                        <i class="fas fa-gavel me-2"></i>Litiges
                    </h2>
                    <div class="content-box">
                        <p class="mb-0">Tout litige relatif à l'utilisation de ce site sera soumis à la loi française et à la compétence exclusive des tribunaux français.</p>
                    </div>
                </section>

                <!-- Back to home button -->
                <div class="text-center mt-5">
                    <a href="<?php echo asset('index.php');?>" class="btn-custom">
                        <i class="fas fa-home me-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </main>


    <?php
    include '../includes/footer.php';
    ?>