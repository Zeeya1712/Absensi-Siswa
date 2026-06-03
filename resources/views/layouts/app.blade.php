<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa - Laravel 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a90d9;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), #2d6cb5) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.3rem;
        }

        .nav .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .nav .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
        }

        .nav .nav-link.active {
            background-color: rgba(255,255,255,0.25);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }

        .card-header {
            background-color: white;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
            padding: 1rem 1.25rem;
        }

        h2, h3, h4, h5 {
            color: #2c3e50;
            font-weight: 600;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #2d6cb5);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3a7bc8, #1e5a9a);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #1e7e34);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #bd2130);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #d39e00);
            border: none;
            color: #212529;
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info-color), #138496);
            border: none;
            color: white;
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .table th {
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f8ff;
        }

        .badge {
            padding: 0.4em 0.8em;
            border-radius: 6px;
            font-weight: 500;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 0.6rem 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 217, 0.15);
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            border-bottom: 2px solid #f0f0f0;
            border-radius: 15px 15px 0 0;
        }

        .modal-footer {
            border-top: 1px solid #f0f0f0;
            border-radius: 0 0 15px 15px;
        }

        .input-group-text {
            border-radius: 8px 0 0 8px;
        }

        .stat-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: scale(1.02);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }

        .stat-card h2 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-card h5 {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .pagination {
            border-radius: 8px;
        }

        .pagination .page-link {
            border-radius: 6px;
            margin: 0 3px;
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color), #2d6cb5);
            border-color: var(--primary-color);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .animate-fade-in-up { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-slide-in { animation: slideIn 0.5s ease-out forwards; }
        
        .card {
            animation: fadeInUp 0.4s ease-out forwards;
        }
        
        .stat-card {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .btn-group .btn {
            transition: all 0.3s ease;
        }

        .btn-group .btn:hover {
            transform: translateY(-2px);
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8faff;
            transform: translateX(3px);
        }

        .alert {
            animation: slideIn 0.4s ease-out forwards;
        }

        .page-header {
            animation: fadeInUp 0.4s ease-out forwards;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), #2d6cb5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #3a7bc8, #1e5a9a);
        }

        .dropdown-menu {
            animation: fadeInUp 0.3s ease-out forwards;
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 10px;
        }

        .modal-content {
            animation: fadeInUp 0.3s ease-out forwards;
        }

        .stat-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .stat-bg-icon {
            position: absolute;
            right: -15px;
            bottom: -15px;
            font-size: 4rem;
            opacity: 0.15;
            color: white;
        }

        .stat-content {
            position: relative;
            z-index: 1;
        }

        .stat-card h2 {
            color: white;
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }

        .stat-card h5 {
            color: rgba(255,255,255,0.9);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .stat-card small {
            color: rgba(255,255,255,0.8);
            font-size: 0.75rem;
        }
    </style>
    @yield('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ Auth::user()->isAdmin() ? route('dashboard') : route('siswa.attendance') }}">
                <img src="{{ asset('images/Presia.png') }}" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                <span class="fw-bold">PRESIA</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-chart-line me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                            <i class="fas fa-users me-1"></i>Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                            <i class="fas fa-calendar-check me-1"></i>Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dispensasi.*') ? 'active' : '' }}" href="{{ route('dispensasi.index') }}">
                            <i class="fas fa-file-signature me-1"></i>Dispensasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                            <i class="fas fa-file-alt me-1"></i>Laporan
                        </a>
                    </li>
                    @elseif(Auth::user()->role == 'siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.attendance') || request()->routeIs('siswa.dispensasi.create') || request()->routeIs('siswa.dispensasi.request') ? 'active' : '' }}" href="{{ route('siswa.attendance') }}">
                            <i class="fas fa-calendar-check me-1"></i>Absensi Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.dispensasi') || request()->routeIs('siswa.dispensasi.*') ? 'active' : '' }}" href="{{ route('siswa.dispensasi') }}">
                            <i class="fas fa-file-signature me-1"></i>Dispensasi
                        </a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text fw-bold">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Siswa' }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('account_created'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h5><i class="fas fa-key me-2"></i>Akun Siswa Dibuat</h5>
                <p class="mb-2">Email: <strong>{{ session('account_created.email') }}</strong></p>
                <p class="mb-0">Password: <strong>{{ session('account_created.password') }}</strong></p>
                <small class="text-danger">Simpan password ini! Password tidak akan ditampilkan lagi.</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="mt-5 py-3 bg-white border-top">
        <div class="container text-center text-muted">
            <small>&copy; {{ date('Y') }} Absensi Siswa - Laravel 12</small>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @yield('scripts')
</body>
</html>
