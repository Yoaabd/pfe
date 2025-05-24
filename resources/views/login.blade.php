<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Algérie Télécom Guelma</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            padding: 0;
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 600px;
            overflow: hidden;
        }

        .login-left {
            background: linear-gradient(135deg, #0066cc 0%, #004499 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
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
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .company-info p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .welcome-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .welcome-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .features-list li::before {
            content: '✓';
            background: rgba(255, 255, 255, 0.2);
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .login-right {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            color: #0066cc;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #666;
            font-size: 1rem;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-input:focus {
            outline: none;
            border-color: #0066cc;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }

        .form-input.error {
            border-color: #e74c3c;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 1.2rem;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #0066cc;
        }

        .forgot-password {
            color: #0066cc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #004499;
        }

        .login-btn {
            background: linear-gradient(45deg, #0066cc, #0052a3);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 102, 204, 0.3);
        }

        .login-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #666;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e1e5e9;
        }

        .divider span {
            padding: 0 20px;
            font-size: 0.9rem;
        }

        .support-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }

        .support-info h4 {
            color: #0066cc;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .support-info p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
            display: none;
        }

        .loading {
            display: none;
            text-align: center;
            color: #0066cc;
            margin-top: 10px;
        }

        .loading::after {
            content: '';
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #0066cc;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .login-left {
                display: none;
            }
            
            .login-right {
                padding: 40px 30px;
            }
            
            .login-title {
                font-size: 1.6rem;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .login-right {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="welcome-content">
                <div class="logo-section">
                    <div class="logo">AT</div>
                    <div class="company-info">
                        <h1>Algérie Télécom</h1>
                        <p>DOT Guelma</p>
                    </div>
                </div>
                
                <h2 class="welcome-title">Bienvenue sur votre plateforme de gestion</h2>
                <p class="welcome-subtitle">
                    Connectez-vous pour accéder au tableau de bord et suivre l'avancement de tous vos projets en temps réel.
                </p>
                
                <ul class="features-list">
                    <li>Suivi en temps réel des projets</li>
                    <li>Tableaux de bord interactifs</li>
                    <li>Gestion d'équipe intégrée</li>
                    <li>Rapports et analyses détaillés</li>
                    <li>Notifications intelligentes</li>
                </ul>
            </div>
        </div>
        
        <div class="login-right">
            <div class="login-header">
                <h1 class="login-title">Connexion</h1>
                <p class="login-subtitle">Accédez à votre espace de travail</p>
            </div>
            
            <div class="error-message" id="errorMessage">
                Nom d'utilisateur ou mot de passe incorrect
            </div>
            @if(session('error'))
    <div style="color: red;">{{ session('error') }}</div>
@endif
            <form class="login-form" id="loginForm" method="POST" action="{{ route('login.submit') }}">
                  @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Adresse Email</label>
                    <input 
                        type="text" 
                        id="username" 
                         name="email"
                        class="form-input" 
                        placeholder="Entrez votre adresse email"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <div style="position: relative;">
                        <input 
                            type="password" 
                            id="password" 
                             name="password"
                            class="form-input" 
                            placeholder="Entrez votre mot de passe"
                            required
                        >
                        <button type="button" class="password-toggle" id="togglePassword">
                            👁️
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe">
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                </div>
                
                <button type="submit" class="login-btn" id="loginBtn">
                    Se connecter
                </button>
                
                <div class="loading" id="loading">
                    Connexion en cours...
                </div>
            </form>
            
            <div class="divider">
                <span>Besoin d'aide ?</span>
            </div>
            
            <div class="support-info">
                <h4>Support Technique</h4>
                <p>📞 +213 (0) 37 XX XX XX</p>
                <p>✉️ support.guelma@at.dz</p>
                <p>🕒 Lun-Jeu: 08h00-16h30 | Dim: 08h00-15h00</p>
            </div>
        </div>
    </div>

    <script>
        // Gestion du formulaire de connexion
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const loading = document.getElementById('loading');
        const errorMessage = document.getElementById('errorMessage');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        // Toggle password visibility
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });

        // Validation en temps réel
        function validateInput(input) {
            if (input.value.trim() === '') {
                input.classList.add('error');
                return false;
            } else {
                input.classList.remove('error');
                return true;
            }
        }

        emailInput.addEventListener('blur', () => validateInput(emailInput));
        passwordInput.addEventListener('blur', () => validateInput(passwordInput));

        // Masquer le message d'erreur lors de la saisie
        emailInput.addEventListener('input', () => {
            errorMessage.style.display = 'none';
            emailInput.classList.remove('error');
        });

        passwordInput.addEventListener('input', () => {
            errorMessage.style.display = 'none';
            passwordInput.classList.remove('error');
        });

        // Gestion de la soumission du formulaire
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = emailInput.value.trim();
            const password = passwordInput.value.trim();
            
            // Validation
            let isValid = true;
            if (!validateInput(emailInput)) isValid = false;
            if (!validateInput(passwordInput)) isValid = false;
            
            if (!isValid) return;
            
            // Simulation de connexion
            loginBtn.disabled = true;
            loading.style.display = 'block';
            errorMessage.style.display = 'none';
            
            try {
                // Simulation d'appel API (remplacez par votre logique réelle)
                await simulateLogin(email, password);
                
                // Succès - redirection vers le tableau de bord
                window.location.href = 'dashboard.html';
                
            } catch (error) {
                // Échec de connexion
                errorMessage.style.display = 'block';
                emailInput.classList.add('error');
                passwordInput.classList.add('error');
                passwordInput.value = '';
            } finally {
                loginBtn.disabled = false;
                loading.style.display = 'none';
            }
        });

        // Simulation de l'authentification
        function simulateLogin(email, password) {
            return new Promise((resolve, reject) => {
                setTimeout(() => {
                    // Simulation de comptes de test
                    const validAccounts = [
                        { email: 'malakchouabi7@gmail.com', password: 'malak2004' role='admin' },
                        { email: 'cmp_ouadzenati@gmail.com', password: 'cmpouadzenati' role='cmp'},
                        { email: 'ayabd@gmail.com', password: 'ayaayaaya' role='surveillant' }
                    ];
                    
                    const isValid = validAccounts.some(account => 
                        account.email === email && account.password === password
                    );
                    
                    if (isValid) {
                        resolve();
                    } else {
                        reject(new Error('Invalid credentials'));
                    }
                }, 1500);
            });
        }

        // Gestion du "Se souvenir de moi"
        const rememberMe = document.getElementById('rememberMe');
        
        // Charger les informations sauvegardées
        if (localStorage.getItem('rememberedEmail')) {
            emailInput.value = localStorage.getItem('rememberedEmail');
            rememberMe.checked = true;
        }

        // Sauvegarder les informations si demandé
        loginForm.addEventListener('submit', function() {
            if (rememberMe.checked) {
                localStorage.setItem('rememberedEmail', emailInput.value);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });

        // Gestion du lien "Mot de passe oublié"
        document.querySelector('.forgot-password').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Veuillez contacter l\'administrateur système pour réinitialiser votre mot de passe.\n\nContact: support.guelma@at.dz\nTél: +213 (0) 37 XX XX XX');
        });

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.login-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                container.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });

        // Raccourci clavier Enter
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && (emailInput === document.activeElement || passwordInput === document.activeElement)) {
                loginForm.dispatchEvent(new Event('submit'));
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && 
                (emailInput === document.activeElement || passwordInput === document.activeElement)) {
                loginForm.dispatchEvent(new Event('submit'));
            }
        });
    </script>
</body>
</html>