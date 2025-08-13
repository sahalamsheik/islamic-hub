<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Islamic Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="bg-light">

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
        <a class="navbar-brand" href="{{ route('home') }}">Islamic Hub</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('namaz.index') }}">Namaz</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('masjids.index') }}">Masjids</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('notices.index') }}">Notices</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('qas.index') }}">Q&A</a></li>
            </ul>
            @auth
                <span class="navbar-text text-white me-3">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="bg-dark text-white py-3 px-4">
        <h2 class="mb-0">Imam Dashboard</h2>
        <p class="text-muted small">Use side nav to post notices, answer Q&A, add masjids.</p>
    </div>

    <!-- Main Layout -->
    <div class="container-fluid">
        <div class="row">
            <!-- Side Navigation -->
            <div class="col-md-3 bg-white border-end py-4">
                <ul class="nav flex-column px-3">
                    <li class="nav-item mb-2"><a class="nav-link text-dark" href="{{ route('notices.index') }}">Notices</a></li>
                    <li class="nav-item mb-2"><a class="nav-link text-dark" href="{{ route('qas.index') }}">Q&A</a></li>
                    <li class="nav-item mb-2"><a class="nav-link text-dark" href="{{ route('masjids.index') }}">Masjids</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
