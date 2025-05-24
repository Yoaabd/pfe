<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Projets - Algérie Télécom Guelma</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0066cc 0%, #004499 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #ff6b00, #ff8533);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 24px;
        }

        .company-info h1 {
            color: #0066cc;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .company-info p {
            color: #666;
            font-size: 0.9rem;
        }

        .login-btn {
            background: linear-gradient(45deg, #0066cc, #0052a3);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 102, 204, 0.3);
        }

        .hero-section {
            text-align: center;
            padding: 80px 0;
            color: white;
        }

        .hero-title {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #0066cc, #00aaff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #0066cc;
        }

        .feature-description {
            color: #666;
            line-height: 1.6;
        }

        .stats-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            margin: 60px 0;
            border-radius: 20px;
            padding: 40px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 10px;
        }

        .stat-item p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }

        footer {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
            padding: 30px 0;
            margin-top: 60px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .contact-info {
            text-align: left;
        }

        .contact-info h4 {
            margin-bottom: 10px;
            color: #00aaff;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .contact-info {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <div class="logo">AT</div>
                    <div class="company-info">
                        <h1>Algérie Télécom</h1>
                        <p>Direction Opérationnelle des Télécommunications - Guelma</p>
                    </div>
                </div>
                <a href="{{ route('login') }}" class="login-btn">Se Connecter</a>

            </div>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="container">
                <h1 class="hero-title">Plateforme de Suivi des Projets</h1>
                <p class="hero-subtitle">
                    Gérez et suivez en temps réel l'avancement de tous vos projets télécoms avec notre solution intégrée de pilotage et de reporting.
                </p>

                <div class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h3>150+</h3>
                            <p>Projets Actifs</p>
                        </div>
                        <div class="stat-item">
                            <h3>95%</h3>
                            <p>Taux de Réussite</p>
                        </div>
                        <div class="stat-item">
                            <h3>24/7</h3>
                            <p>Monitoring</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>Équipes Connectées</p>
                        </div>
                    </div>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3 class="feature-title">Tableau de Bord Intelligent</h3>
                        <p class="feature-description">
                            Visualisez l'état d'avancement de tous vos projets en un coup d'œil avec des graphiques interactifs et des KPI en temps réel.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🎯</div>
                        <h3 class="feature-title">Suivi des Objectifs</h3>
                        <p class="feature-description">
                            Définissez et suivez les objectifs de chaque projet avec des indicateurs de performance personnalisés et des alertes automatiques.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">👥</div>
                        <h3 class="feature-title">Gestion d'Équipe</h3>
                        <p class="feature-description">
                            Coordonnez vos équipes, assignez des tâches et suivez la progression de chaque membre sur les différents projets.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">📈</div>
                        <h3 class="feature-title">Rapports Détaillés</h3>
                        <p class="feature-description">
                            Générez des rapports complets et personnalisés pour analyser les performances et prendre des décisions éclairées.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🔔</div>
                        <h3 class="feature-title">Notifications Intelligentes</h3>
                        <p class="feature-description">
                            Recevez des alertes personnalisées pour les échéances, les retards et les événements importants de vos projets.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🌐</div>
                        <h3 class="feature-title">Accès Multi-Plateforme</h3>
                        <p class="feature-description">
                            Accédez à votre plateforme depuis n'importe quel appareil : ordinateur, tablette ou smartphone.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="contact-info">
                    <h4>Contact</h4>
                    <p>📍 Guelma, Algérie</p>
                    <p>📞 +213 (0) 37 XX XX XX</p>
                    <p>✉️ contact.guelma@at.dz</p>
                </div>
                <div>
                    <p>&copy; 2025 Algérie Télécom - Direction Opérationnelle des Télécommunications Guelma</p>
                    <p>Tous droits réservés</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Animation d'apparition progressive des cartes
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Initialiser l'animation
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.feature-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
                observer.observe(card);
            });
        });

      
    </script>
</body>
</html>