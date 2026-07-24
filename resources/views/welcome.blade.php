
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GearLend — Premium Equipment Rentals</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Styling -->
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --dark-bg: #0f172a;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #1e293b 100%);
            color: #ffffff;
            padding: 100px 0 120px;
            position: relative;
        }

        .hero-badge {
            background-color: rgba(79, 70, 229, 0.2);
            color: #818cf8;
            border: 1px solid rgba(129, 140, 248, 0.3);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-brand {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-brand:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-brand {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 10px;
        }

        .btn-outline-brand:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .feature-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background-color: #eef2ff;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .category-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .category-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
        }

        footer {
            background-color: var(--dark-bg);
            color: #94a3b8;
            padding: 40px 0;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand text-white fs-4" href="#">
                <i class="bi bi-camera-reels-fill text-primary me-2"></i>GearLend
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-m-auto navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item me-3"><a class="nav-link active" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#categories">Categories</a></li>
                    
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a href="{{ url('/dashboard') }}" class="btn btn-brand btn-sm">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                </a>
                            </li>
                        @else
                            <li class="nav-item me-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Log in</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="btn btn-brand btn-sm px-3">Sign Up</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <span class="hero-badge mb-3 d-inline-block">
                <i class="bi bi-lightning-charge-fill me-1"></i> Professional Gear Rental Platform
            </span>
            <h1 class="display-3 fw-extrabold text-white mb-4">
                Rent High-End Cinema & Audio Gear On Demand
            </h1>
            <p class="lead text-slate-300 col-lg-8 mx-auto mb-5 text-secondary">
                Access top-tier cameras, lenses, drones, and lighting for your next creative project without the huge upfront cost.
            </p>
            <div class="d-flex justify-content-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-brand btn-lg">Browse Catalog</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-brand btn-lg">Get Started Free</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Explore Items</a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Trust Stats -->
    <div class="bg-white py-4 border-bottom shadow-sm">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 py-2">
                    <h3 class="fw-bold text-dark mb-0">500+</h3>
                    <p class="text-muted small mb-0">Verified Cameras & Gear</p>
                </div>
                <div class="col-md-4 py-2 border-start border-end">
                    <h3 class="fw-bold text-dark mb-0">100%</h3>
                    <p class="text-muted small mb-0">Insured Rentals</p>
                </div>
                <div class="col-md-4 py-2">
                    <h3 class="fw-bold text-dark mb-0">24/7</h3>
                    <p class="text-muted small mb-0">Customer Support</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">How GearLend Works</h2>
                <p class="text-muted">Rent gear in three simple steps</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4 feature-card">
                        <div class="icon-box mb-3">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4 class="fw-bold text-dark">1. Select Gear</h4>
                        <p class="text-muted mb-0">Browse our vast inventory of cameras, drones, lighting, and audio equipment.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 p-4 feature-card">
                        <div class="icon-box mb-3">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h4 class="fw-bold text-dark">2. Choose Dates</h4>
                        <p class="text-muted mb-0">Pick your rental start and end dates. See transparent daily pricing instantly.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 p-4 feature-card">
                        <div class="icon-box mb-3">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="fw-bold text-dark">3. Reserve & Shoot</h4>
                        <p class="text-muted mb-0">Confirm your booking online and pick up your gear ready for your shoot!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Explore Top Categories</h2>
                <p class="text-muted">Everything you need for cinema, studio, and event production</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="category-card text-center">
                        <i class="bi bi-camera-fill text-primary fs-1 mb-2"></i>
                        <h5 class="fw-bold">Cameras</h5>
                        <p class="text-muted small mb-0">Full-Frame, Cinema & Mirrorless</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card text-center">
                        <i class="bi bi-airplane-fill text-primary fs-1 mb-2"></i>
                        <h5 class="fw-bold">Drones</h5>
                        <p class="text-muted small mb-0">4K & 5.1K Aerial Drones</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card text-center">
                        <i class="bi bi-mic-fill text-primary fs-1 mb-2"></i>
                        <h5 class="fw-bold">Audio</h5>
                        <p class="text-muted small mb-0">Wireless Mics & Recorders</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card text-center">
                        <i class="bi bi-lightbulb-fill text-primary fs-1 mb-2"></i>
                        <h5 class="fw-bold">Lighting</h5>
                        <p class="text-muted small mb-0">LED Panels, Softboxes & Stands</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="mb-3">
                <a class="navbar-brand text-white fs-4" href="#">
                    <i class="bi bi-camera-reels-fill text-primary me-2"></i>GearLend
                </a>
            </div>
            <p class="small mb-0">&copy; {{ date('Y') }} GearLend Inc. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
