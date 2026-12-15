<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owais — Laravel Developer</title>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="luxury-bg d-flex flex-column">

    <!-- Navbar -->
  <nav class="navbar md:navbar-expand bg-black-luxury border-bottom border-gold sticky-top py-3" data-bs-theme="dark">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand brand-logo fw-bold fs-4 text-white" href="{{ url('/') }}">
            OWAIS<span class="text-primary">.DEV</span>
        </a>

        <!-- Mobile Drawer Toggler -->
        <button class="btn-icon navbar-toggler border-gold" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <!-- Responsive Drawer Menu -->
        <dialog class="drawer drawer-end bg-black-luxury text-light" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header border-bottom border-gold">
                <h5 class="drawer-title brand-logo text-primary mb-0" id="navbarDrawerLabel">OWAIS.DEV</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>

            <div class="drawer-body mb-2 md:mb-0 align-items-md-center">
                <ul class="nav navbar-nav me-auto gap-md-3">
                    <li class="nav-item">
                        <a class="nav-link active text-primary fw-semibold" aria-current="page" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>

                    <!-- Dropdown Menu -->
                    <li class="nav-item">
                        <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                            Services
                        </button>
                        <div class="menu bg-dark-card border border-gold">
                            <a class="menu-item text-light" href="#web-dev">Laravel Web Apps</a>
                            <a class="menu-item text-light" href="#api-dev">REST API Development</a>
                            <hr class="menu-divider border-gold">
                            <a class="menu-item text-primary" href="#contact">Custom Consultation</a>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                </ul>

                <!-- Search Form & Hire Button -->
                <div class="hstack gap-2 mt-3 mt-md-0">
                    <form class="hstack gap-2" role="search" action="{{ url('/') }}" method="GET">
                        <input class="form-control bg-dark text-light border-gold" type="search" name="q" placeholder="Search projects..." aria-label="Search"/>
                        <button class="btn btn-primary btn-icon" type="submit" aria-label="Search">
                            <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </dialog>
    </div>
</nav>

    <!-- Main Split-Screen Hero Section -->
    <main class="container flex-grow-1 py-5">
        <div class="row align-items-center g-5 py-lg-4">

            <!-- Left Column: Intro & CTA -->
            <div class="col-lg-7 text-center text-lg-start">
                <div class="gold-pill d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill fw-semibold small mb-4">
                    <span class="gold-dot"></span>
                    Laravel {{ app()->version() }} • Ready to Build
                </div>

                <h1 class="luxury-heading mb-4 text-primary">
                    Hi, I'm <span class="gold-text">Owais</span>.<br>
                    Crafting Royal Web Experiences.
                </h1>

                <p class="lead text-muted-gold mb-4 mx-auto mx-lg-0" style="max-width: 540px;">
                    Building clean, scalable, and high-performance web applications with Laravel. Everything is configured and ready for production.
                </p>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="https://laravel.com" target="_blank" class="btn btn-gold-solid btn-lg px-4 py-3 rounded-2 fw-bold">
                        Explore Documentation
                    </a>
                    <a href="#projects" class="btn btn-gold-outline btn-lg px-4 py-3 rounded-2 fw-semibold">
                        View Projects
                    </a>
                </div>
            </div>

            <!-- Right Column: Developer Spec Card -->
            <div class="col-lg-5">
                <div class="spec-card p-4 p-md-5 rounded-4 position-relative">
                    <span class="badge-edition">LARAVEL WORKSPACE</span>

                    <div class="spec-item pb-3 mb-3">
                        <small class="text-uppercase text-muted-gold tracking-wide">Core Stack</small>
                        <h4 class="text-gold fw-bold mb-0 mt-1">Laravel {{ app()->version() }} & PHP {{ PHP_VERSION }}</h4>
                    </div>

                    <div class="spec-item pb-3 mb-3">
                        <small class="text-uppercase text-muted-gold tracking-wide">Architecture</small>
                        <h4 class="text-white fw-bold mb-0 mt-1">REST APIs & MVC Pattern</h4>
                    </div>

                    <div class="spec-item">
                        <small class="text-uppercase text-muted-gold tracking-wide">Status</small>
                        <h4 class="text-gold fw-bold mb-0 mt-1">Available for Projects</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bento Grid Feature Section -->
        <section id="projects" class="mt-5 pt-4">
            <div class="row g-4">
                <!-- Wide Card -->
                <div class="col-lg-8">
                    <div class="gold-card gold-card-featured h-100 p-4 rounded-4">
                        <span class="text-gold small fw-bold text-uppercase">01 / Backend</span>
                        <h3 class="h4 fw-bold text-white mt-2 mb-3">Clean & Scalable Architecture</h3>
                        <p class="text-muted-gold mb-0">
                            Structured MVC pattern powered by modern PHP {{ PHP_VERSION }}, fast routing, middleware security, and optimized performance for enterprise-grade applications.
                        </p>
                    </div>
                </div>

                <!-- Standard Card -->
                <div class="col-lg-4">
                    <div class="gold-card h-100 p-4 rounded-4">
                        <span class="text-gold small fw-bold text-uppercase">02 / Data</span>
                        <h3 class="h4 fw-bold text-white mt-2 mb-3">Database Ready</h3>
                        <p class="text-muted-gold mb-0">
                            Seamless migrations, Eloquent ORM, and secure query handling out of the box.
                        </p>
                    </div>
                </div>

                <!-- Standard Card -->
                <div class="col-lg-5">
                    <div class="gold-card h-100 p-4 rounded-4">
                        <span class="text-gold small fw-bold text-uppercase">03 / UI & UX</span>
                        <h3 class="h4 fw-bold text-white mt-2 mb-3">Modern Frontend</h3>
                        <p class="text-muted-gold mb-0">
                            Blade templating engine seamlessly paired with Bootstrap 5, Vite, Vue, or React.
                        </p>
                    </div>
                </div>

                <!-- Wide Card -->
                <div class="col-lg-7">
                    <div class="gold-card h-100 p-4 rounded-4">
                        <span class="text-gold small fw-bold text-uppercase">04 / Deployment</span>
                        <h3 class="h4 fw-bold text-white mt-2 mb-3">Production & Cloud Ready</h3>
                        <p class="text-muted-gold mb-0">
                            Configured for zero-downtime deployments, queue workers, caching, and automated testing workflows.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="gold-footer text-center py-4 text-muted-gold small mt-auto">
        <div class="container">
            &copy; {{ date('Y') }} <span class="text-gold fw-semibold">Owais.dev</span> — Powered by Laravel.
        </div>
    </footer>

</body>
</html>
