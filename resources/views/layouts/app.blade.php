<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bibliothèque') - BiblioGest</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --sidebar-width: 260px; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        /* ══ SIDEBAR ══ */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #1e3a5f, #2c5f8a);
            color: #fff; z-index: 1000;
            overflow-y: auto;
            display: flex; flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.5rem; text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h4 { margin: 0; font-weight: 700; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7); padding: 0.75rem 1.5rem;
            display: flex; align-items: center; gap: 0.75rem;
            transition: all 0.2s; border-left: 3px solid transparent;
            text-decoration: none;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff; background: rgba(255,255,255,0.1);
            border-left-color: #ffc107;
        }
        .sidebar .section-title {
            color: rgba(255,255,255,0.4); font-size: 0.7rem;
            text-transform: uppercase; letter-spacing: 1px;
            padding: 0.5rem 1.5rem; margin-top: 1rem;
        }
        .sidebar .sidebar-footer {
            margin-top: auto; padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* ══ MAIN ══ */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .top-bar {
            background: #fff; padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            display: flex; justify-content: space-between; align-items: center;
        }
        .content { padding: 2rem; }

        /* ══ CARDS ══ */
        .stat-card {
            background: #fff; border-radius: 12px; padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
    </style>
</head>
<body>

    <!-- ══════ SIDEBAR ══════ -->
    <nav class="sidebar">
        <div class="brand">
            <h4><i class="bi bi-book"></i> BiblioGest</h4>
            <small>Gestion de Bibliothèque</small>
        </div>

        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </a>
            </li>

            <li><div class="section-title">Bibliothèque</div></li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                   href="{{ route('books.index') }}">
                    <i class="bi bi-book"></i> Livres
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                   href="{{ route('categories.index') }}">
                    <i class="bi bi-tags"></i> Catégories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
                   href="{{ route('members.index') }}">
                    <i class="bi bi-people"></i> Membres
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}"
                   href="{{ route('loans.index') }}">
                    <i class="bi bi-arrow-left-right"></i> Emprunts
                </a>
            </li>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <li><div class="section-title">Administration</div></li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                       href="{{ route('users.index') }}">
                        <i class="bi bi-people-fill"></i> Utilisateurs
                    </a>
                </li>
            @endif
        </ul>

        <div class="sidebar-footer">
            <small style="color: rgba(255,255,255,0.5);">
                Connecté :<br>
                <strong style="color:#fff;">{{ auth()->user()->name ?? '' }}</strong><br>
                @if(auth()->check())
                    <span class="badge {{ auth()->user()->role === 'admin' ? 'bg-danger' : 'bg-info' }} mt-1">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                @endif
            </small>
        </div>
    </nav>

    <!-- ══════ CONTENU PRINCIPAL ══════ -->
    <div class="main-content">
        <div class="top-bar">
            <h5 class="mb-0">@yield('title', 'Tableau de bord')</h5>
            <div class="dropdown">
                <a href="#" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name ?? '' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text">
                            <small class="text-muted">{{ auth()->user()->email ?? '' }}</small>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </a>
                    </li>
                </ul>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong><i class="bi bi-x-circle"></i> Erreurs :</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>