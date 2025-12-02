<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Apotek Sehat - @yield('title', 'Dashboard')</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        
        <!-- AOS Animation Library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        
        <!-- Ionicons -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        
        <style>
            :root {
                --primary-color: #0ea5e9;
                --primary-dark: #0284c7;
                --primary-light: #38bdf8;
                --secondary-color: #10b981;
                --accent-color: #f59e0b;
                --danger-color: #ef4444;
                --warning-color: #f59e0b;
                --success-color: #10b981;
                --info-color: #3b82f6;
                --light-color: #f0f9ff;
                --dark-color: #0c4a6e;
                --text-dark: #1e293b;
                --text-light: #64748b;
                --bg-light: #f8fafc;
                --white: #ffffff;
                --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
                --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 2px 4px rgba(0,0,0,0.06);
                --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 6px 10px rgba(0,0,0,0.08);
                --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 20px rgba(0,0,0,0.1);
                --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: var(--bg-light);
                color: var(--text-dark);
                line-height: 1.6;
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 10px;
            }

            ::-webkit-scrollbar-track {
                background: var(--bg-light);
            }

            ::-webkit-scrollbar-thumb {
                background: var(--primary-color);
                border-radius: 10px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: var(--primary-dark);
            }

            /* Navbar Styles */
            .navbar {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                box-shadow: var(--shadow-sm);
                transition: var(--transition);
                padding: 1rem 0;
                border-radius: 0 0 20px 20px;
            }

            .navbar-brand {
                font-weight: 700;
                font-size: 1.5rem;
                color: var(--primary-color) !important;
                display: flex;
                align-items: center;
                transition: var(--transition);
            }

            .navbar-brand:hover {
                transform: scale(1.05);
            }

            .navbar-brand i {
                margin-right: 0.5rem;
                font-size: 1.8rem;
            }

            .nav-link {
                font-weight: 500;
                color: var(--text-dark) !important;
                margin: 0 0.25rem;
                padding: 0.5rem 1rem !important;
                border-radius: 50px;
                transition: var(--transition);
                position: relative;
            }

            .nav-link:hover {
                color: var(--primary-color) !important;
                background-color: var(--light-color);
                transform: translateY(-2px);
            }

            .nav-link.active {
                color: var(--white) !important;
                background-color: var(--primary-color);
            }

            .dropdown-menu {
                border: none;
                box-shadow: var(--shadow-lg);
                border-radius: 15px;
                padding: 0.5rem;
                margin-top: 0.5rem;
            }

            .dropdown-item {
                border-radius: 10px;
                padding: 0.75rem 1rem;
                transition: var(--transition);
                font-weight: 500;
            }

            .dropdown-item:hover {
                background-color: var(--light-color);
                color: var(--primary-color);
                transform: translateX(5px);
            }

            /* Card Styles */
            .card {
                border: none;
                border-radius: 20px;
                box-shadow: var(--shadow-sm);
                transition: var(--transition);
                overflow: hidden;
            }

            .card:hover {
                box-shadow: var(--shadow-md);
                transform: translateY(-2px);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: var(--white);
                border: none;
                padding: 1.5rem;
                font-weight: 600;
            }

            /* Button Styles */
            .btn {
                border-radius: 50px;
                font-weight: 500;
                padding: 0.5rem 1.5rem;
                transition: var(--transition);
                border: none;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: var(--white);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
                background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            }

            .btn-success {
                background: linear-gradient(135deg, var(--success-color), #059669);
                color: var(--white);
            }

            .btn-success:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
                background: linear-gradient(135deg, #059669, var(--success-color));
            }

            .btn-danger {
                background: linear-gradient(135deg, var(--danger-color), #dc2626);
                color: var(--white);
            }

            .btn-danger:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
                background: linear-gradient(135deg, #dc2626, var(--danger-color));
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6b7280, #4b5563);
                color: var(--white);
            }

            .btn-secondary:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
                background: linear-gradient(135deg, #4b5563, #6b7280);
            }

            .btn-outline-primary {
                color: var(--primary-color);
                border: 2px solid var(--primary-color);
                background: transparent;
            }

            .btn-outline-primary:hover {
                background: var(--primary-color);
                color: var(--white);
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
            }

            .btn-outline-secondary {
                color: var(--text-light);
                border: 2px solid var(--text-light);
                background: transparent;
            }

            .btn-outline-secondary:hover {
                background: var(--text-light);
                color: var(--white);
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
            }

            /* Form Styles */
            .form-control, .form-select {
                border: 2px solid #e2e8f0;
                border-radius: 15px;
                padding: 0.75rem 1rem;
                font-size: 1rem;
                transition: var(--transition);
            }

            .form-control:focus, .form-select:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.25);
            }

            .form-label {
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 0.5rem;
            }

            /* Table Styles */
            .table {
                border-radius: 15px;
                overflow: hidden;
            }

            .table thead th {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: var(--white);
                border: none;
                font-weight: 600;
                padding: 1rem;
            }

            .table tbody tr {
                transition: var(--transition);
            }

            .table tbody tr:hover {
                background-color: var(--light-color);
                transform: scale(1.01);
            }

            .table tbody td {
                padding: 1rem;
                vertical-align: middle;
            }

            /* Badge Styles */
            .badge {
                border-radius: 50px;
                padding: 0.5rem 1rem;
                font-weight: 500;
            }

            /* Alert Styles */
            .alert {
                border: none;
                border-radius: 15px;
                padding: 1rem 1.5rem;
                font-weight: 500;
            }

            .alert-success {
                background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
                color: var(--success-color);
                border-left: 4px solid var(--success-color);
            }

            .alert-danger {
                background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
                color: var(--danger-color);
                border-left: 4px solid var(--danger-color);
            }

            .alert-warning {
                background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
                color: var(--warning-color);
                border-left: 4px solid var(--warning-color);
            }

            .alert-info {
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(59, 130, 246, 0.05));
                color: var(--info-color);
                border-left: 4px solid var(--info-color);
            }

            /* Modal Styles */
            .modal-content {
                border: none;
                border-radius: 20px;
                box-shadow: var(--shadow-xl);
            }

            .modal-header {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: var(--white);
                border: none;
                border-radius: 20px 20px 0 0;
            }

            .modal-footer {
                border: none;
                border-radius: 0 0 20px 20px;
            }

            /* Input Group Styles */
            .input-group-text {
                background: var(--light-color);
                border: 2px solid #e2e8f0;
                border-radius: 15px 0 0 15px;
                color: var(--primary-color);
            }

            .input-group .form-control {
                border-radius: 0 15px 15px 0;
            }

            /* Pagination Styles */
            .pagination .page-link {
                border: none;
                margin: 0 0.25rem;
                border-radius: 10px;
                color: var(--primary-color);
                font-weight: 500;
            }

            .pagination .page-item.active .page-link {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: var(--white);
            }

            .pagination .page-link:hover {
                background: var(--light-color);
                color: var(--primary-dark);
            }

            /* Loading Spinner */
            .spinner-border-sm {
                width: 1rem;
                height: 1rem;
                border-width: 0.15rem;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .navbar {
                    padding: 0.75rem 0;
                }
                
                .navbar-brand {
                    font-size: 1.25rem;
                }
                
                .nav-link {
                    padding: 0.5rem 0.75rem !important;
                    margin: 0.25rem 0;
                }
                
                .btn {
                    padding: 0.5rem 1rem;
                    font-size: 0.9rem;
                }
            }

            /* Animation Classes */
            .fade-in-up {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.6s ease;
            }

            .fade-in-up.active {
                opacity: 1;
                transform: translateY(0);
            }

            /* Pulse Animation */
            .pulse {
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.7);
                }
                70% {
                    box-shadow: 0 0 0 10px rgba(14, 165, 233, 0);
                }
                100% {
                    box-shadow: 0 0 0 0 rgba(14, 165, 233, 0);
                }
            }

            /* Floating Animation */
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            .float-animation {
                animation: float 3s ease-in-out infinite;
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home.page') }}">
                    <i class="fas fa-plus-medical"></i>
                    Apotek Sehat
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home.page') ? 'active' : '' }}" href="{{ route('home.page') }}">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>

                        @if (Auth::check())
                            @if (Auth::user()->role == "admin")
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ request()->routeIs('medicine.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-pills me-2"></i> Obat
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('medicine.home') }}"><i class="fas fa-list me-2"></i> Data Obat</a></li>
                                        <li><a class="dropdown-item" href="{{ route('medicine.create') }}"><i class="fas fa-plus-circle me-2"></i> Tambah Obat</a></li>
                                        <li><a class="dropdown-item" href="{{ route('medicine.stock') }}"><i class="fas fa-cube me-2"></i> Stok Obat</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('order.*') ? 'active' : '' }}" href="{{ route('order.data') }}">
                                        <i class="fas fa-file-invoice me-2"></i> Laporan Pembelian
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.home') }}">
                                        <i class="fas fa-users me-2"></i> Kelola Pengguna
                                    </a>
                                </li>

                            @elseif (Auth::user()->role == "cashier")
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kasir.order.index') ? 'active' : '' }}" href="{{ route('kasir.order.index') }}">
                                        <i class="fas fa-receipt me-2"></i> Daftar Pembelian
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kasir.order.create') ? 'active' : '' }}" href="{{ route('kasir.order.create') }}">
                                        <i class="fas fa-plus-circle me-2"></i> Transaksi Baru
                                    </a>
                                </li>
                            @endif
                        @endif
                    </ul>

                    <ul class="navbar-nav">
                        @if(Auth::check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle bg-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i> {{ Auth::user() ? Auth::user()->name : 'Guest' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container mt-4 mb-5">
            @yield('content')
        </div>
    
        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        
        <script>
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.style.padding = '0.5rem 0';
                    navbar.style.boxShadow = 'var(--shadow-md)';
                } else {
                    navbar.style.padding = '1rem 0';
                    navbar.style.boxShadow = 'var(--shadow-sm)';
                }
            });

            // Add animation to elements
            document.addEventListener('DOMContentLoaded', function() {
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver(function(entries) {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.fade-in-up').forEach(el => {
                    observer.observe(el);
                });
            });
        </script>
        
        @stack('script')
    </body>
</html>