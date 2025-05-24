<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Algérie Télécom Guelma</title>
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
            min-height: calc(100vh - 70px);
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 2rem;
            color: #333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }

        /* User Management Section */
        .user-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #0066cc, #0052a3);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.3);
        }

        .btn-success {
            background: linear-gradient(45deg, #28a745, #20a038);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(45deg, #ffc107, #e0a800);
            color: #212529;
        }

        .search-box {
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            width: 300px;
            transition: border-color 0.3s ease;
        }

        .search-box:focus {
            outline: none;
            border-color: #0066cc;
        }

        /* Users Table */
        .users-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: linear-gradient(135deg, #0066cc, #004499);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .user-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-chef {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-surveillant {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .badge-entrepreneur {
            background: #e8f5e8;
            color: #388e3c;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #0066cc;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .close-btn {
            background: #6c757d;
            color: white;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
        }

        .stat-card.users { border-left-color: #0066cc; }
        .stat-card.projects { border-left-color: #28a745; }
        .stat-card.active { border-left-color: #ffc107; }
        .stat-card.completed { border-left-color: #17a2b8; }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .user-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .table-container {
                overflow-x: auto;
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
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">Gestion des Comptes</h1>
            <p class="page-subtitle">Gérez les utilisateurs et leurs accès à la plateforme</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card users">
                <div class="stat-number" id="totalUsers">12</div>
                <div class="stat-label">Total Utilisateurs</div>
            </div>
            <div class="stat-card projects">
                <div class="stat-number">8</div>
                <div class="stat-label">Projets Actifs</div>
            </div>
            <div class="stat-card active">
                <div class="stat-number">5</div>
                <div class="stat-label">Chefs CMP</div>
            </div>
            <div class="stat-card completed">
                <div class="stat-number">4</div>
                <div class="stat-label">Surveillants</div>
            </div>
        </div>

<!-- User Actions -->
<div class="user-actions">
    <button class="btn btn-primary" onclick="document.getElementById('userModal').classList.add('show')">
        ➕ Ajouter Utilisateur
    </button>
    <input type="text" class="search-box" placeholder="Rechercher un utilisateur..." id="searchInput">
</div>

<!-- Users Table -->
<div class="users-table">
    <table class="table" id="usersTable">
        <thead>
            <tr>
                <th>Nom Complet</th>
                <th>Email</th>
                <th>Role</th>
                <th>CMP</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
          <tr data-user='{!! json_encode([
    'id' => $user->id,
    'name' => $user->name,
    'email' => $user->email,
    'role' => $user->role,
    'cmp_id' => $user->cmp_id,
]) !!}'>


                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td><span class="user-badge">{{ $user->role }}</span></td>
                <td>{{ optional($user->cmp)->nom_cmp ?? '—' }}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-warning btn-sm edit-btn">✏️ Modifier</button>

                        <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">
                                🗑️ Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal for Add User -->
<div class="modal" id="userModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Ajouter un Utilisateur</h2>
        </div>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nom Complet</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select class="form-control" name="role" required>
                    <option value="">Sélectionner un type</option>
                    <option value="Chef CMP">Chef CMP</option>
                    <option value="Surveillant">Surveillant</option>
                    <option value="Entrepreneur">Entrepreneur</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">CMP</label>
                <select name="cmp_id" class="form-control" required>
                    @foreach ($cmps as $cmp)
                    <option value="{{ $cmp->id }}">{{ $cmp->nom_cmp}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de Passe</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn close-btn" onclick="document.getElementById('userModal').classList.remove('show')">Annuler</button>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal for Edit User -->
<div class="modal" id="editUserModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Modifier un Utilisateur</h2>
        </div>

        <form method="POST" id="editUserForm" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editUserId" />

            <div class="form-group">
                <label class="form-label">Nom Complet</label>
                <input type="text" class="form-control" name="name" id="editUserName" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="editUserEmail" required>
            </div>

            <div class="form-group">
                <label class="form-label">Role</label>
                <select class="form-control" name="role" id="editUserRole" required>
                    <option value="">Sélectionner un type</option>
                    <option value="Chef CMP">Chef CMP</option>
                    <option value="Surveillant">Surveillant</option>
                    <option value="Entrepreneur">Entrepreneur</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">CMP</label>
                <select name="cmp_id" id="editUserCmp" class="form-control" required>
                    @foreach ($cmps as $cmp)
                    <option value="{{ $cmp->id }}">{{ $cmp->nom_cmp }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mot de Passe (laisser vide si inchangé)</label>
                <input type="password" class="form-control" name="password" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label class="form-label">Confirmer Mot de Passe</label>
                <input type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
            </div>

            <div class="modal-actions">
                <button type="button" class="btn close-btn" onclick="closeEditModal()">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- Styles Modal (تأكد من وجودها لكي يظهر المودال بشكل صحيح) -->
<style>
    .modal {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    .modal.show {
        display: flex;
    }
    .modal-content {
        background: white;
        padding: 20px;
        border-radius: 6px;
        max-width: 500px;
        width: 90%;
    }
</style>

<!-- Script لإدارة فتح وغلق المودال -->
<script>
    const editModal = document.getElementById('editUserModal');
    const editForm = document.getElementById('editUserForm');

    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function () {
            const tr = this.closest('tr');
            const user = JSON.parse(tr.getAttribute('data-user'));

            // ملأ بيانات النموذج
            document.getElementById('editUserId').value = user.id;
            document.getElementById('editUserName').value = user.name;
            document.getElementById('editUserEmail').value = user.email;
            document.getElementById('editUserRole').value = user.role;
            document.getElementById('editUserCmp').value = user.cmp_id ?? '';

            // تعيين رابط التحديث للفورم
            editForm.action = `/users/${user.id}`;

            // فتح المودال
            editModal.classList.add('show');
        });
    });

    function closeEditModal() {
        editModal.classList.remove('show');
    }

    // إغلاق المودال عند الضغط خارج محتوى المودال
    window.addEventListener('click', function(e) {
        if (e.target === editModal) {
            closeEditModal();
        }
    });

    // إغلاق مودال الإضافة بنفس الطريقة
    const addModal = document.getElementById('userModal');
    window.addEventListener('click', function(e) {
        if (e.target === addModal) {
            addModal.classList.remove('show');
        }
    });

    // --- بحث بسيط في الجدول ---
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');

        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const role = row.querySelector('td:nth-child(3)').textContent.toLowerCase();

            if (name.includes(filter) || email.includes(filter) || role.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
</body>
</html>