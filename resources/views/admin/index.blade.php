@extends('admin.dashboard')

@section('content')

<!-- Dashboard Header -->
            <div class="dashboard-header d-flex justify-content-between align-items-center">
                <h2>Tableau de Bord</h2>
                <div class="d-flex align-items-center">
                    <div class="input-group me-3" style="width: 300px;">
                        <input type="text" class="form-control" placeholder="Rechercher...">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <button class="btn btn-light position-relative me-2">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            5
                        </span>
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-2"></i> Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i> Déconnexion</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mt-4">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h2>24</h2>
                        <p>Actualités publiées</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h2>15</h2>
                        <p>Réalisations</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h2>42</h2>
                        <p>Messages non lus</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h2>8</h2>
                        <p>Événements à venir</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Actions Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="quick-action-card">
                                        <div class="action-icon">
                                            <i class="fas fa-plus"></i>
                                        </div>
                                        <h5>Ajouter Actualité</h5>
                                        <p class="text-muted">Publier une nouvelle actualité</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="quick-action-card">
                                        <div class="action-icon">
                                            <i class="fas fa-chart-bar"></i>
                                        </div>
                                        <h5>Voir Statistiques</h5>
                                        <p class="text-muted">Analyser les données</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="quick-action-card">
                                        <div class="action-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <h5>Gérer Utilisateurs</h5>
                                        <p class="text-muted">Modifier les permissions</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="quick-action-card">
                                        <div class="action-icon">
                                            <i class="fas fa-calendar-plus"></i>
                                        </div>
                                        <h5>Créer Événement</h5>
                                        <p class="text-muted">Planifier un nouvel événement</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Messages Récents</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="recent-messages">
                                <div class="message-item unread">
                                    <div class="d-flex justify-content-between">
                                        <h6>Jean Dupont</h6>
                                        <small class="text-muted">Il y a 10 min</small>
                                    </div>
                                    <p class="mb-0">Bonjour, j'aimerais signaler un problème de collecte dans mon quartier...</p>
                                </div>
                                <div class="message-item">
                                    <div class="d-flex justify-content-between">
                                        <h6>Marie Lambert</h6>
                                        <small class="text-muted">Il y a 2 heures</small>
                                    </div>
                                    <p class="mb-0">Merci pour la récente initiative de nettoyage, c'était formidable!</p>
                                </div>
                                <div class="message-item unread">
                                    <div class="d-flex justify-content-between">
                                        <h6>Association Écologique</h6>
                                        <small class="text-muted">Il y a 5 heures</small>
                                    </div>
                                    <p class="mb-0">Nous souhaiterions collaborer sur un projet de recyclage...</p>
                                </div>
                                <div class="message-item">
                                    <div class="d-flex justify-content-between">
                                        <h6>Paul Martin</h6>
                                        <small class="text-muted">Hier</small>
                                    </div>
                                    <p class="mb-0">J'ai une suggestion pour améliorer le tri sélectif dans notre ville...</p>
                                </div>
                                <div class="message-item">
                                    <div class="d-flex justify-content-between">
                                        <h6>Service Technique</h6>
                                        <small class="text-muted">11 août</small>
                                    </div>
                                    <p class="mb-0">Rapport mensuel des activités de nettoyage disponible...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upcoming Events -->
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Événements à Venir</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Journée de nettoyage - Cotonou</h6>
                                        <small class="text-muted">3 jours</small>
                                    </div>
                                    <p class="mb-1">Place de l'Étoile Rouge</p>
                                    <small class="text-muted">Samedi 21 août, 8h-12h</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Atelier de recyclage</h6>
                                        <small class="text-muted">5 jours</small>
                                    </div>
                                    <p class="mb-1">Centre Culturel</p>
                                    <small class="text-muted">Lundi 23 août, 15h-17h</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Réunion des bénévoles</h6>
                                        <small class="text-muted">8 jours</small>
                                    </div>
                                    <p class="mb-1">Mairie de Porto-Novo</p>
                                    <small class="text-muted">Jeudi 26 août, 10h-12h</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Campagne de sensibilisation</h6>
                                        <small class="text-muted">12 jours</small>
                                    </div>
                                    <p class="mb-1">Marché Dantokpa</p>
                                    <small class="text-muted">Lundi 30 août, 9h-16h</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sample Content for Other Pages -->
            <div class="row mt-4" id="otherPages" style="display:none;">
                <div class="col-12">
                    <div class="page-content">
                        <h3 id="pageTitle">Page de Contenu</h3>
                        <p>Ceci est une démonstration du contenu d'une autre page. Les sous-menus fonctionnent maintenant sur toutes les pages.</p>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i> Problème des sous-menus résolu!
                        </div>
                        <p>Pour tester le fonctionnement des sous-menus:</p>
                        <ol>
                            <li>Cliquez sur n'importe quel menu principal dans la barre latérale</li>
                            <li>Observez l'ouverture/fermeture du sous-menu</li>
                            <li>Cliquez sur un élément de sous-menu pour naviguer</li>
                        </ol>
                    </div>
                </div>
            </div>
@endsection