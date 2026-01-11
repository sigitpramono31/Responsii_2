<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuku Mangan | Toko Kuliner</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
<style>
        :root {
            --primary-color: #ff9f43; /* Warm Orange */
            --secondary-color: #ff6b6b; /* Soft Red */
            --dark-text: #2d3436;
            --light-bg: #fdfaf7;
            --footer-bg: #2d3436;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--light-bg);
            color: var(--dark-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar & Footer Styling */
        .navbar {
            background: linear-gradient(to right, #2d3436, #1e272e) !important;
            padding: 1rem 0;
        }

        .navbar-brand { 
            font-family: 'Playfair Display', serif; 
            font-weight: 700; 
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            letter-spacing: 1px;
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: var(--footer-bg) !important;
            border-top: 5px solid var(--primary-color);
        }

        /* Global Button Override */
        .btn-primary {
            background: var(--primary-color);
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.4);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">TUKU MANGAN <i class="fas fa-utensils ms-2"></i></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    
                    @auth
                        <li class="nav-item">
                            <a class="nav-link position-relative text-white" href="{{ route('cart') }}">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="badge rounded-pill bg-danger">{{ count((array) session('cart')) }}</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle text-white fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ url('/admin') }}">Dashboard Admin</a></li>
                                @endif
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-white me-2" href="{{ route('register') }}">Daftar</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm px-4 rounded-pill" href="{{ url('/login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-4 mt-5 text-center">
        <p class="m-0">&copy; 2026 Tuku Mangan.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>
</html>
