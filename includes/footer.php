<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <a href="<?php echo asset('index.php'); ?>" class="footer-logo">
                    <div class="logo-z">Z</div>
                    <span class="logo-text">CODE</span>
                </a>
                <p>Solutions web sur-mesure pour entrepreneurs ambitieux.</p>
            </div>

            <div class="footer-links">
                <div class="footer-column">
                    <h4>Navigation</h4>
                    <a href="<?php echo asset('index.php'); ?>"><i class="fas fa-home"></i> Accueil</a>
                    <a href="<?php echo asset('index.php#services'); ?>"><i class="fas fa-cog"></i> Services</a>
                    <a href="<?php echo asset('index.php#portfolio'); ?>"><i class="fas fa-briefcase"></i> Portfolio</a>
                    <a href="<?php echo asset('parcours.php'); ?>"><i class="fas fa-user"></i> À propos</a>
                </div>

                <div class="footer-column">
                    <h4>Services</h4>
                    <a href="<?php echo asset('services/sites-web.php'); ?>"><i class="fas fa-laptop-code"></i> Sites Web</a>
                    <a href="<?php echo asset('services/e-commerce.php'); ?>"><i class="fas fa-shopping-cart"></i> E-Commerce</a>
                    <a href="<?php echo asset('services/maintenance.php'); ?>"><i class="fas fa-tools"></i> Maintenance</a>
                </div>

      <div class="footer-column">
                    <h4>Légal</h4>
                    <a href="<?php echo asset('legal/mentionslegales.php');?>"><i class="fa-solid fa-circle-info"></i></i>Mention légales</a>
                    <a href="<?php echo asset('legal/cg.php');?>"><i class="fa-solid fa-file-contract"></i></i>Condition générale</a>
                    <a href="<?php echo asset('legal/politique-confidentialite.php');?>"><i class="fa-solid fa-lock"></i></i>Politique de confidentialité</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 Z Code Digital Solutions. Tous droits réservés.</p>
            <div class="footer-love">
                <span>Fait avec</span>
                <i class="fas fa-heart heart"></i>
                <span>en Normandie</span>
            </div>
        </div>
    </div>
</footer>

<button class="scroll-top" id="scrollTop" aria-label="Retour en haut">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="<?php echo asset('assets/js/script.js'); ?>"></script>

</body>
</html>