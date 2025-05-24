<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Algérie Télécom Guelma</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            overflow-x: hidden;
        }

       /* Topbar */
        .topbar {
            background: linear-gradient(135deg, #0066cc 0%, #004499 100%);
            color: white;
            padding: 0 20px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #ff6b00, #ff8533);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 18px;
        }

        .company-name {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 70px;
            left: 0;
            width: 280px;
            height: calc(100vh - 70px);
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 900;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.collapsed {
            transform: translateX(-280px);
        }

        .sidebar-header {
            padding: 30px 25px 20px;
            border-bottom: 1px solid #e1e5e9;
        }

        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0066cc;
            margin-bottom: 5px;
        }

        .sidebar-subtitle {
            font-size: 0.9rem;
            color: #666;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            color: #555;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background: #f8f9fa;
            color: #0066cc;
            border-left-color: #0066cc;
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(0, 102, 204, 0.1) 0%, rgba(0, 102, 204, 0.05) 100%);
            color: #0066cc;
            border-left-color: #0066cc;
            font-weight: 600;
        }

        .menu-icon {
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - 70px);
        }

        .main-content.expanded {
            margin-left: 0;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #0066cc, #00aaff);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.projects {
            background: linear-gradient(45deg, #0066cc, #00aaff);
        }

        .stat-icon.accounts {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .stat-icon.ods {
            background: linear-gradient(45deg, #ff6b00, #ff8533);
        }

        .stat-icon.devis {
            background: linear-gradient(45deg, #6f42c1, #8e44ad);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .stat-change.positive {
            color: #28a745;
        }

        .stat-change.negative {
            color: #dc3545;
        }

        /* Charts Section */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .chart-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .chart-header {
            margin-bottom: 25px;
        }

        .chart-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .chart-subtitle {
            color: #666;
            font-size: 0.9rem;
        }

        .chart-canvas {
            max-height: 300px;
        }

        /* Recent Activity */
        .activity-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .activity-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e1e5e9;
            background: linear-gradient(90deg, #f8f9fa, #fff);
        }

        .activity-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
        }

        .activity-list {
            padding: 0;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px 30px;
            border-bottom: 1px solid #f0f2f5;
            transition: background 0.3s ease;
        }

        .activity-item:hover {
            background: #f8f9fa;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            color: #333;
            margin-bottom: 5px;
        }

        .activity-time {
            color: #666;
            font-size: 0.85rem;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-280px);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 15px;
            }

            .topbar-right {
                gap: 10px;
            }

            .user-profile span {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 20px 15px;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #0066cc;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
   <!-- Topbar -->
    <div class="topbar">
        <div class="logo-section">
            <div class="logo">AT</div>
            <div class="company-name">Algérie Télécom - Guelma</div>
        </div>
        <div class="user-info">
            <div class="user-avatar">AD</div>
            <span>Admin</span>
            <button class="logout-btn">Déconnexion</button>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Menu Principal</div>
            <div class="sidebar-subtitle">Gestion des projets</div>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ route('admin-dashboard') }}" class="menu-item active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </a>
            <a href="{{ route('comptes') }}" class="menu-item" data-section="accounts">
                <span class="menu-icon">👥</span>
                <span>Comptes</span>
            </a>
              <a href={{ route('cmps.index') }} class="menu-item" data-section="accounts">
                <span class="menu-icon">👥</span>
                <span>CMPs</span>
            </a>
             <a href={{ route('surveillants.index') }} class="menu-item" data-section="accounts">
                <span class="menu-icon">👥</span>
                <span>Surveillants</span>
            </a>
             <a href={{ route('entreprises.index') }} class="menu-item" data-section="accounts">
                <span class="menu-icon">👥</span>
                <span>Entreprises</span>
            </a>
            <a href="{{ route('projets.index') }}" class="menu-item" data-section="projects">
                <span class="menu-icon">📁</span>
                <span>Projets</span>
            </a>
            <a href="#" class="menu-item" data-section="ods">
                <span class="menu-icon">🚀</span>
                <span>ODS de Démarrage</span>
            </a>
            <a href="#" class="menu-item" data-section="devis">
                <span class="menu-icon">💰</span>
                <span>Devis Estimatif/Quantitatif</span>
            </a>
            <a href="#" class="menu-item" data-section="reports">
                <span class="menu-icon">📈</span>
                <span>Rapports</span>
            </a>
            <a href="#" class="menu-item" data-section="settings">
                <span class="menu-icon">⚙️</span>
                <span>Paramètres</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="page-header">
            <h1 class="page-title">Tableau de Bord</h1>
            <p class="page-subtitle">Vue d'ensemble des activités et performances</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value" id="projectsCount">145</div>
                        <div class="stat-label">Projets Actifs</div>
                        <div class="stat-change positive">
                            ↗️ +12% ce mois
                        </div>
                    </div>
                    <div class="stat-icon projects">📁</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value" id="accountsCount">89</div>
                        <div class="stat-label">Comptes Gérés</div>
                        <div class="stat-change positive">
                            ↗️ +5% ce mois
                        </div>
                    </div>
                    <div class="stat-icon accounts">👥</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value" id="odsCount">67</div>
                        <div class="stat-label">ODS en Cours</div>
                        <div class="stat-change positive">
                            ↗️ +8% ce mois
                        </div>
                    </div>
                    <div class="stat-icon ods">🚀</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value" id="devisCount">234</div>
                        <div class="stat-label">Devis Validés</div>
                        <div class="stat-change negative">
                            ↘️ -2% ce mois
                        </div>
                    </div>
                    <div class="stat-icon devis">💰</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-grid">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Évolution des Projets</h3>
                    <p class="chart-subtitle">Progression mensuelle sur 6 mois</p>
                </div>
                <canvas id="projectsChart" class="chart-canvas"></canvas>
            </div>

            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Répartition par Type</h3>
                    <p class="chart-subtitle">Distribution des projets par catégorie</p>
                </div>
                <canvas id="typeChart" class="chart-canvas"></canvas>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Performance Mensuelle</h3>
                    <p class="chart-subtitle">Comparaison des objectifs vs réalisations</p>
                </div>
                <canvas id="performanceChart" class="chart-canvas"></canvas>
            </div>

            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Budget vs Dépenses</h3>
                    <p class="chart-subtitle">Suivi financier des projets</p>
                </div>
                <canvas id="budgetChart" class="chart-canvas"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-section">
            <div class="activity-header">
                <h3 class="activity-title">Activités Récentes</h3>
            </div>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon" style="background: #28a745;">✓</div>
                    <div class="activity-content">
                        <div class="activity-text">Projet "Fibre Optique Zone Nord" terminé avec succès</div>
                        <div class="activity-time">Il y a 2 heures</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon" style="background: #0066cc;">📊</div>
                    <div class="activity-content">
                        <div class="activity-text">Nouveau devis généré pour le projet "Extension Réseau Sud"</div>
                        <div class="activity-time">Il y a 4 heures</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon" style="background: #ff6b00;">⚠️</div>
                    <div class="activity-content">
                        <div class="activity-text">Retard signalé sur le projet "Maintenance Centrale"</div>
                        <div class="activity-time">Il y a 6 heures</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon" style="background: #6f42c1;">👤</div>
                    <div class="activity-content">
                        <div class="activity-text">Nouveau compte créé pour l'équipe technique</div>
                        <div class="activity-time">Il y a 1 jour</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon" style="background: #dc3545;">🔄</div>
                    <div class="activity-content">
                        <div class="activity-text">Mise à jour du statut ODS pour 3 projets</div>
                        <div class="activity-time">Il y a 1 jour</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let sidebarCollapsed = false;
        
        // Gestion du menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebarCollapsed = !sidebarCollapsed;
            
            if (sidebarCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            } else {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }
        });

        // Gestion du menu mobile
        function handleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768) {
                document.getElementById('menuToggle').addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('show');
                });
                
                document.addEventListener('click', function(e) {
                    if (!sidebar.contains(e.target) && !document.getElementById('menuToggle').contains(e.target)) {
                        sidebar.classList.remove('show');
                    }
                });
            }
        }

        // Navigation dans le sidebar
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all items
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');
                
                // Update page content based on section
                const section = this.dataset.section;
                updatePageContent(section);
            });
        });

        // Fonction pour mettre à jour le contenu
        function updatePageContent(section) {
            const pageTitle = document.querySelector('.page-title');
            const pageSubtitle = document.querySelector('.page-subtitle');
            
            const titles = {
                dashboard: { title: 'Tableau de Bord', subtitle: 'Vue d\'ensemble des activités et performances' },
                accounts: { title: 'Gestion des Comptes', subtitle: 'Administration des utilisateurs et permissions' },
                projects: { title: 'Gestion des Projets', subtitle: 'Suivi et administration des projets' },
                ods: { title: 'ODS de Démarrage', subtitle: 'Gestion des ordres de service de démarrage' },
                devis: { title: 'Devis Estimatif/Quantitatif', subtitle: 'Création et gestion des devis' },
                reports: { title: 'Rapports', subtitle: 'Analyses et statistiques détaillées' },
                settings: { title: 'Paramètres', subtitle: 'Configuration du système' }
            };
            
            if (titles[section]) {
                pageTitle.textContent = titles[section].title;
                pageSubtitle.textContent = titles[section].subtitle;
            }
        }

        // Configuration des graphiques
        function initializeCharts() {
            // Graphique d'évolution des projets
            const projectsCtx = document.getElementById('projectsChart').getContext('2d');
            new Chart(projectsCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Projets Terminés',
                        data: [12, 19, 23, 17, 28, 32],
                        borderColor: '#0066cc',
                        backgroundColor: 'rgba(0, 102, 204, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Projets Démarrés',
                        data: [8, 15, 18, 22, 25, 29],
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Graphique en camembert pour les types
            const typeCtx = document.getElementById('typeChart').getContext('2d');
            new Chart(typeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Fibre Optique', 'Infrastructure', 'Maintenance', 'Extension'],
                    datasets: [{
                        data: [35, 25, 20, 20],
                        backgroundColor: [
                            '#0066cc',
                            '#28a745',
                            '#ff6b00',
                            '#6f42c1'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });

            // Graphique de performance
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            new Chart(performanceCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Objectif',
                        data: [100, 100, 100, 100, 100, 100],
                        backgroundColor: 'rgba(0, 102, 204, 0.3)',
                        borderColor: '#0066cc',
                        borderWidth: 1
                    }, {
                        label: 'Réalisé',
                        data: [85, 92, 78, 96, 89, 94],
                        backgroundColor: 'rgba(40, 167, 69, 0.8)',
                        borderColor: '#28a745',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 120
                        }
                    }
                }
            });

            // Graphique budget
            const budgetCtx = document.getElementById('budgetChart').getContext('2d');
            new Chart(budgetCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Budget Alloué (M DA)',
                        data: [150, 180, 200, 220, 250, 280],
                        borderColor: '#0066cc',
                        backgroundColor: 'rgba(0, 102, 204, 0.1)',
                        tension: 0.4,
                        fill: false
                    }, {
                        label: 'Dépenses Réelles (M DA)',
                        data: [120, 145, 175, 195, 215, 240],
                        borderColor: '#ff6b00',
                        backgroundColor: 'rgba(255, 107, 0, 0.1)',
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

     