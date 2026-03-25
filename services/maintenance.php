<?php include "../includes/header.php"; ?>

<section id="maintenance" class="service-detail">
    <div class="container">
        <!-- En-tête Premium -->
        <div class="service-header">
            <span class="service-category">Services / Maintenance & Support</span>
            <h1>Maintenance & Support Web</h1>
            <p class="lead">
                Gardez votre site web sécurisé, performant et à jour avec un accompagnement technique professionnel. Tranquillité d'esprit garantie pour vous concentrer sur votre activité.
            </p>
            <div class="service-meta">
                <span><i class="fas fa-shield-alt"></i> Sécurité renforcée</span>
                <span><i class="fas fa-clock"></i> Support réactif</span>
                <span><i class="fas fa-sync"></i> Mises à jour régulières</span>
            </div>
        </div>

        <!-- Hero Image -->
        <div class="service-hero">
            <img src="<?php echo asset('assets/images/maintenance.jpg'); ?>" alt="Maintenance et support de sites web professionnels">
        </div>

        <!-- Contenu principal -->
        <div class="service-content">
            
            <!-- Pourquoi la maintenance est essentielle -->
            <div class="content-block intro-block">
                <h2>Pourquoi maintenir votre site web ?</h2>
                <div class="intro-grid">
                    <div class="intro-card">
                        <div class="intro-icon">🔒</div>
                        <h3>Sécurité renforcée</h3>
                        <p>Les failles de sécurité sont découvertes quotidiennement. Un site non maintenu est une porte ouverte aux pirates : vol de données, malwares, défaçage.</p>
                    </div>
                    <div class="intro-card">
                        <div class="intro-icon">⚡</div>
                        <h3>Performance optimale</h3>
                        <p>Un site lent perd des visiteurs. La maintenance préventive maintient votre site rapide et fluide, améliore votre référencement Google.</p>
                    </div>
                    <div class="intro-card">
                        <div class="intro-icon">💰</div>
                        <h3>Économies long terme</h3>
                        <p>Corriger un site piraté coûte 10x plus cher qu'une maintenance préventive. Évitez les refonte complètes dues à la négligence.</p>
                    </div>
                </div>
            </div>

            <!-- Ce qui est inclus -->
            <div class="content-block">
                <h2>Services de maintenance inclus</h2>
                <p class="block-subtitle">Un accompagnement technique complet pour garantir la pérennité de votre présence en ligne</p>
                
                <div class="features-detailed">
                    <div class="feature-detailed">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h3>Mises à Jour Sécurité</h3>
                            <p>Application des correctifs de sécurité critiques, mise à jour PHP, frameworks, CMS et extensions. Protection contre les failles connues.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-hdd"></i>
                        <div>
                            <h3>Sauvegardes Automatiques</h3>
                            <p>Backups complets réguliers (fichiers + base de données) sur serveurs distants sécurisés. Restauration rapide en cas de problème.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-heartbeat"></i>
                        <div>
                            <h3>Monitoring & Surveillance</h3>
                            <p>Surveillance continue de la disponibilité et des performances. Alertes automatiques et intervention rapide en cas d'anomalie.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-tachometer-alt"></i>
                        <div>
                            <h3>Optimisation Performance</h3>
                            <p>Compression images, nettoyage base de données, optimisation cache. Maintien d'un temps de chargement optimal pour vos visiteurs.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-bug"></i>
                        <div>
                            <h3>Correction de Bugs</h3>
                            <p>Identification et résolution des dysfonctionnements, erreurs d'affichage, problèmes de compatibilité entre navigateurs.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <h3>Rapports d'Activité</h3>
                            <p>Rapport mensuel détaillé : statistiques, disponibilité, actions effectuées, recommandations d'amélioration personnalisées.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-life-ring"></i>
                        <div>
                            <h3>Support Technique</h3>
                            <p>Assistance par email pour vos questions techniques. Aide pour la gestion quotidienne de votre site et résolution de problèmes.</p>
                        </div>
                    </div>

                    <div class="feature-detailed">
                        <i class="fas fa-edit"></i>
                        <div>
                            <h3>Modifications Mineures</h3>
                            <p>Heures incluses chaque mois pour petits ajustements : changements de textes, ajouts d'images, corrections de contenu.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formules -->
            <div class="content-block">
                <h2>Formules de maintenance</h2>
                <p class="block-subtitle">Choisissez l'accompagnement adapté à la taille et aux besoins de votre site</p>
                
                <div class="site-types">
                    <div class="site-type-card">
                        <div class="card-icon">🛡️</div>
                        <h3>Maintenance Essentielle</h3>
                        <p>Protection de base pour petits sites vitrines avec trafic modéré. L'essentiel pour rester en ligne en toute sécurité.</p>
                        <ul class="card-features">
                            <li><i class="fas fa-check"></i> Mises à jour mensuelles</li>
                            <li><i class="fas fa-check"></i> Sauvegarde hebdomadaire</li>
                            <li><i class="fas fa-check"></i> Monitoring uptime 24/7</li>
                            <li><i class="fas fa-check"></i> Support email (48h)</li>
                            <li><i class="fas fa-check"></i> 1h modifications/mois</li>
                            <li><i class="fas fa-check"></i> Rapport mensuel</li>
                        </ul>
                        <div class="card-price">
                            <span class="price-from">À partir de</span>
                            <span class="price-amount">70€/mois</span>
                        </div>
                         <a href="<?php echo asset('index.php#contact'); ?>" class="card-cta">Souscrire</a>
                    </div>

                    <div class="site-type-card featured">
                        <div class="card-badge">Recommandé</div>
                        <div class="card-icon">🚀</div>
                        <h3>Maintenance Professionnelle</h3>
                        <p>Solution complète pour sites e-commerce et applications nécessitant disponibilité et réactivité maximales.</p>
                        <ul class="card-features">
                            <li><i class="fas fa-check"></i> Mises à jour prioritaires</li>
                            <li><i class="fas fa-check"></i> Sauvegarde quotidienne</li>
                            <li><i class="fas fa-check"></i> Monitoring avancé + alertes</li>
                            <li><i class="fas fa-check"></i> Support prioritaire (24h)</li>
                            <li><i class="fas fa-check"></i> 3h modifications/mois</li>
                            <li><i class="fas fa-check"></i> Optimisation mensuelle</li>
                            <li><i class="fas fa-check"></i> Rapport détaillé</li>
                            <li><i class="fas fa-check"></i> Correctifs sécurité urgents</li>
                        </ul>
                        <div class="card-price">
                            <span class="price-from">À partir de</span>
                            <span class="price-amount">120€/mois</span>
                        </div>
                         <a href="<?php echo asset('index.php#contact'); ?>" class="card-cta">Souscrire</a>
                    </div>

                    <div class="site-type-card">
                        <div class="card-icon">⚡</div>
                        <h3>Maintenance Sur-Mesure</h3>
                        <p>Accompagnement dédié pour applications critiques, gros trafic ou besoins spécifiques nécessitant une attention particulière.</p>
                        <ul class="card-features">
                            <li><i class="fas fa-check"></i> Tout du plan Pro inclus</li>
                            <li><i class="fas fa-check"></i> Support 24/7 disponible</li>
                            <li><i class="fas fa-check"></i> Heures dev personnalisées</li>
                            <li><i class="fas fa-check"></i> Audit sécurité trimestriel</li>
                            <li><i class="fas fa-check"></i> Tests de charge</li>
                            <li><i class="fas fa-check"></i> Plan reprise activité</li>
                        </ul>
                        <div class="card-price">
                            <span class="price-from">Sur devis</span>
                            <span class="price-amount">Dès 250€/mois</span>
                        </div>
                         <a href="<?php echo asset('index.php#contact'); ?>" class="card-cta">Discuter du projet</a>
                    </div>
                </div>
            </div>

            <!-- Services complémentaires -->
            <div class="content-block">
                <h2>Interventions ponctuelles</h2>
                <p class="block-subtitle">Services à la demande en dehors des forfaits mensuels</p>
                
                <div class="addon-services">
                    <div class="addon-card">
                        <div class="addon-icon">🔒</div>
                        <h4>Audit Sécurité</h4>
                        <p>Analyse complète des vulnérabilités et recommandations</p>
                        <span class="addon-price">Sur devis</span>
                    </div>

                    <div class="addon-card">
                        <div class="addon-icon">⚡</div>
                        <h4>Optimisation Performance</h4>
                        <p>Audit approfondi et optimisation complète</p>
                        <span class="addon-price">Sur devis</span>
                    </div>

                    <div class="addon-card">
                        <div class="addon-icon">🚑</div>
                        <h4>Dépannage Urgent</h4>
                        <p>Intervention immédiate site en panne</p>
                        <span class="addon-price">Sur devis</span>
                    </div>

                    <div class="addon-card">
                        <div class="addon-icon">🔄</div>
                        <h4>Migration Hébergeur</h4>
                        <p>Transfert complet vers nouvel hébergement</p>
                        <span class="addon-price">Sur devis</span>
                    </div>

                    <div class="addon-card">
                        <div class="addon-icon">📊</div>
                        <h4>Mise à Jour Majeure</h4>
                        <p>Migration PHP, CMS ou framework avec tests</p>
                        <span class="addon-price">Sur devis</span>
                    </div>

                    <div class="addon-card">
                        <div class="addon-icon">🔍</div>
                        <h4>Audit SEO Technique</h4>
                        <p>Analyse SEO complète avec plan d'action</p>
                        <span class="addon-price">Sur devis</span>
                    </div>
                </div>
            </div>

            <!-- Garanties -->
            <div class="content-block guarantees-block">
                <h2>Mes engagements</h2>
                <div class="guarantees-grid">
                    <div class="guarantee-item">
                        <i class="fas fa-handshake"></i>
                        <h3>Sans engagement</h3>
                        <p>Résiliation possible à tout moment avec préavis de 30 jours</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-clock"></i>
                        <h3>Réactivité garantie</h3>
                        <p>Réponse sous 48h maximum (24h pour formule Pro)</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-chart-line"></i>
                        <h3>Transparence totale</h3>
                        <p>Rapports détaillés de toutes les interventions effectuées</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Sécurité prioritaire</h3>
                        <p>Application immédiate des correctifs de sécurité critiques</p>
                    </div>
                </div>
            </div>

            <!-- Processus -->
            <div class="content-block process-block">
                <h2>Comment ça fonctionne ?</h2>
                <p class="block-subtitle">Un processus simple pour une collaboration sereine</p>
                
                <div class="process-timeline">
                    <div class="process-step">
                        <div class="step-header">
                            <div class="step-number">01</div>
                        </div>
                        <h3>Audit Initial</h3>
                        <p>Analyse complète de l'état actuel de votre site : sécurité, performance, sauvegardes, versions logicielles. Identification des points à améliorer prioritairement.</p>
                        <div class="step-deliverable">📋 Livrable : Rapport d'audit complet</div>
                    </div>

                    <div class="process-step">
                        <div class="step-header">
                            <div class="step-number">02</div>
                        </div>
                        <h3>Mise en Place</h3>
                        <p>Configuration des outils de monitoring, mise en place des sauvegardes automatiques, installation des protections de sécurité. Votre site est sous surveillance.</p>
                        <div class="step-deliverable">🔧 Livrable : Outils configurés + Accès</div>
                    </div>

                    <div class="process-step">
                        <div class="step-header">
                            <div class="step-number">03</div>
                        </div>
                        <h3>Maintenance Continue</h3>
                        <p>Surveillance 24/7, mises à jour régulières, optimisations, corrections. Vous recevez des rapports mensuels détaillés sur l'état de votre site.</p>
                        <div class="step-deliverable">📊 Livrable : Rapports mensuels</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Final Premium -->
        <div class="service-cta-final">
            <div class="cta-content">
                <h2>Protégez votre investissement digital</h2>
                <p>Dormez tranquille pendant que je veille sur votre site web</p>
                <div class="cta-features">
                    <span><i class="fas fa-check-circle"></i> Sans engagement</span>
                    <span><i class="fas fa-check-circle"></i> Premier audit gratuit</span>
                    <span><i class="fas fa-check-circle"></i> Devis personnalisé</span>
                </div>
                <a href="<?php echo asset('index.php#contact'); ?>" class="btn-cta-large">
                    <i class="fas fa-shield-alt"></i> Souscrire à la maintenance
                </a>
                <p class="cta-reassurance">✨ Réponse sous 24h • Intervention rapide garantie</p>
            </div>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>