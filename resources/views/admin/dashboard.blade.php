<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Bénin Villes Propres</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2e8b57;
            --primary-light: #3cb371;
            --secondary: #1e5f3a;
            --dark: #2d3748;
            --light: #f8f9fa;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        #sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        #sidebar.collapsed .sidebar-link-text,
        #sidebar.collapsed .submenu-arrow,
        #sidebar.collapsed .sidebar-footer {
            display: none;
        }
        
        #sidebar.collapsed .sidebar-header h3 {
            display: none;
        }
        
        #sidebar.collapsed .sidebar-link {
            justify-content: center;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-header h3 {
            margin: 0;
            font-weight: 600;
            white-space: nowrap;
        }
        
        .sidebar-menu {
            padding: 20px 0;
            height: calc(100vh - 120px);
            overflow-y: auto;
        }
        
        .sidebar-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap;
            position: relative;
        }
        
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 500;
        }
        
        .sidebar-link i {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-toggle {
            position: absolute;
            right: -15px;
            top: 20px;
            background: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            z-index: 1001;
            color: var(--primary);
        }
        
        /* Submenu Styles */
        .submenu-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
        }
        
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding-left: 20px;
        }
        
        .submenu.open {
            max-height: 500px;
        }
        
        .submenu-link {
            padding: 8px 15px;
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 5px;
            margin: 3px 0;
            font-size: 0.9rem;
            position: relative;
            padding-left: 30px;
        }
        
        .submenu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }
        
        .submenu-link::before {
            content: "•";
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .submenu-link.active::before {
            color: white;
        }
        
        .submenu-link.active {
            color: white;
            font-weight: 500;
        }
        
        .has-submenu.open > .sidebar-link .submenu-arrow i {
            transform: rotate(90deg);
        }
        
        /* Main Content Styles */
        #main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            padding: 20px;
        }
        
        #main-content.collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        .dashboard-header {
            background: white;
            color: var(--dark);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px;
            background: rgba(46, 139, 87, 0.1);
            color: var(--primary);
        }
        
        .recent-messages {
            max-height: 500px;
            overflow-y: auto;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .message-item {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        
        .message-item:hover {
            background-color: #f8f9fa;
            border-left-color: var(--primary);
        }
        
        .unread {
            background-color: #f0f8ff;
        }
        
        .quick-action-card {
            transition: all 0.3s ease;
            cursor: pointer;
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
            transition: all 0.3s ease;
            background: rgba(46, 139, 87, 0.1);
            color: var(--primary);
        }
        
        .quick-action-card:hover .action-icon {
            transform: scale(1.1);
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 auto;
        }
        
        .page-content {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            min-height: 400px;
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            #sidebar {
                left: -var(--sidebar-width);
            }
            
            #sidebar.collapsed {
                left: 0;
                width: var(--sidebar-collapsed-width);
            }
            
            #main-content {
                margin-left: 0;
            }
            
            #main-content.collapsed {
                margin-left: var(--sidebar-collapsed-width);
            }
            
            .sidebar-toggle {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div id="sidebar">
        <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div>
        
        <div class="sidebar-header">
            <h3>Admin BVP</h3>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('admin.admin.index') }}" class="sidebar-link active">
                <i class="fas fa-tachometer-alt"></i>
                <span class="sidebar-link-text">Tableau de bord</span>
            </a>
            
            <!-- Actualités avec sous-menu -->
            <div class="has-submenu">
                <a href="{{ route('admin.actualites.index') }}" class="sidebar-link">
                    <i class="fas fa-newspaper"></i>
                    <span class="sidebar-link-text">Actualités</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="{{ route('admin.actualites.index') }}" class="submenu-link">Liste des actualités</a>
                    <a href="{{ route('admin.actualites.create') }}" class="submenu-link">Poster une actualité</a>
                    <a href="" class="submenu-link">Catégories</a>
                </div>
            </div>
            
            <!-- Réalisations avec sous-menu -->
            <div class="has-submenu">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-trophy"></i>
                    <span class="sidebar-link-text">Réalisations</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="{{ route('admin.realisations.index') }}" class="submenu-link">Toutes les réalisations</a>
                    <a href="{{ route('admin.realisations.create') }}" class="submenu-link">Ajouter une réalisation</a>
                    <a href="#" class="submenu-link">Statistiques</a>
                </div>
            </div>
            
            <!-- Messages avec sous-menu -->
            <div class="has-submenu">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-envelope"></i>
                    <span class="sidebar-link-text">Messages</span>
                    <span class="badge bg-danger ms-auto">3</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="#" class="submenu-link">Boîte de réception</a>
                    <a href="#" class="submenu-link">Envoyés</a>
                    <a href="#" class="submenu-link">Brouillons</a>
                    <a href="#" class="submenu-link">Corbeille</a>
                </div>
            </div>
            
            <!-- Événements avec sous-menu -->
            <div class="has-submenu">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="sidebar-link-text">Événements</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="#" class="submenu-link">Calendrier</a>
                    <a href="#" class="submenu-link">Créer un événement</a>
                    <a href="#" class="submenu-link">Participants</a>
                </div>
            </div>
            
            <!-- Statistiques avec sous-menu -->
            <div class="has-submenu">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-chart-line"></i>
                    <span class="sidebar-link-text">Statistiques</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="#" class="submenu-link">Générales</a>
                    <a href="#" class="submenu-link">Par ville</a>
                    <a href="#" class="submenu-link">Par période</a>
                </div>
            </div>
            
            <!-- Paramètres avec sous-menu -->
            <div class="has-submenu">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-cog"></i>
                    <span class="sidebar-link-text">Paramètres</span>
                    <span class="submenu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
                <div class="submenu">
                    <a href="#" class="submenu-link">Profil</a>
                    <a href="#" class="submenu-link">Sécurité</a>
                    <a href="#" class="submenu-link">Préférences</a>
                    <a href="#" class="submenu-link">Utilisateurs</a>
                    <a href="#" class="submenu-link">Permissions</a>
                </div>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <div class="avatar mb-2">AU</div>
            <div class="small">Admin User</div>
            <div class="small text-white-50">Administrateur</div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
  <script>
    // Sidebar Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        // Toggle sidebar collapse
        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            
            // Change toggle icon
            const icon = sidebarToggle.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
            }
        }
        
        // Event listeners
        sidebarToggle.addEventListener('click', toggleSidebar);
        
        // Mark message as read when clicked
        const messageItems = document.querySelectorAll('.message-item');
        messageItems.forEach(item => {
            item.addEventListener('click', function() {
                if (this.classList.contains('unread')) {
                    this.classList.remove('unread');
                    const badge = this.querySelector('.badge');
                    if (badge) {
                        badge.remove();
                    }
                }
            });
        });
        
        // Animation for cards on page load
        const cards = document.querySelectorAll('.stat-card, .quick-action-card');
        
        cards.forEach((card, index) => {
            // Add slight delay for each card
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
        });
        
        // Initially set opacity to 0 and slightly below for animation
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        });
        
        // Submenu functionality - FIXED
        document.querySelectorAll('.has-submenu > .sidebar-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Prevent default only if sidebar is not collapsed
                if (!sidebar.classList.contains('collapsed')) {
                    e.preventDefault();
                    const parent = this.parentElement;
                    const submenu = this.nextElementSibling;
                    const arrow = this.querySelector('.submenu-arrow i');
                    
                    // Toggle current submenu
                    parent.classList.toggle('open');
                    submenu.classList.toggle('open');
                    
                    // Rotate arrow icon
                    if (submenu.classList.contains('open')) {
                        arrow.style.transform = 'rotate(90deg)';
                    } else {
                        arrow.style.transform = 'rotate(0deg)';
                    }
                }
            });
        });
        
        // Simulate loading data
        updateStats();
    });
    
    // Update stats with animation
    function updateStats() {
        const stats = {
            actualites: 24,
            realisations: 15,
            messages: 42,
            events: 8
        };
        
        document.querySelectorAll('.stat-card h2').forEach((el, index) => {
            const target = Object.values(stats)[index];
            animateValue(el, 0, target, 1000);
        });
    }
    
    // Animate counting up
    function animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            element.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
</script>
</body>
</html>