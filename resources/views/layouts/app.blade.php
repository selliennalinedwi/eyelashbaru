
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Eyelash Treatment Booking') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            color: #ff69b4 !important;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #ff69b4;
            border-color: #ff69b4;
        }
        .btn-primary:hover {
            background-color: #ff1493;
            border-color: #ff1493;
        }
        .sidebar {
            background-color: #fff;
            min-height: 100vh;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1);
        }
        .sidebar .nav-link {
            color: #333;
            padding: 12px 20px;
            border-radius: 0;
        }
        .sidebar .nav-link:hover {
            background-color: #f8f9fa;
            color: #ff69b4;
        }
        .sidebar .nav-link.active {
            background-color: #ff69b4;
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .stats-card {
            background: linear-gradient(135deg, #ff69b4, #ff1493);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }
    </style>
    <link href="{{ asset('node_modules/cropperjs/dist/cropper.min.css') }}" rel="stylesheet">
</head>
<body>
    @auth
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar p-3" style="width: 250px;">
            <div class="text-center mb-4">
                <h5 class="navbar-brand mb-0">{{ config('app.name', 'Eyelash Treatment') }}</h5>
            </div>

            <ul class="nav nav-pills flex-column">
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner' || auth()->user()->role === 'superadmin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.treatments*') ? 'active' : '' }}" href="{{ route('admin.treatments') }}">
                        <i class="fas fa-spa me-2"></i> Treatments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}" href="{{ route('admin.customers') }}">
                        <i class="fas fa-users me-2"></i> Customers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings') }}">
                        <i class="fas fa-calendar me-2"></i> Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}" href="{{ route('admin.payments') }}">
                        <i class="fas fa-credit-card me-2"></i> Payments
                    </a>
                </li>
                @endif

                @if(auth()->user()->role === 'owner' || auth()->user()->role === 'superadmin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">
                        <i class="fas fa-chart-line me-2"></i> Owner Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('owner.reports*') ? 'active' : '' }}" href="{{ route('owner.reports') }}">
                        <i class="fas fa-chart-bar me-2"></i> Financial Reports
                    </a>
                </li>
                @endif

                @if(auth()->user()->role === 'superadmin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" href="{{ route('superadmin.dashboard') }}">
                        <i class="fas fa-cog me-2"></i> SuperAdmin Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.restore') ? 'active' : '' }}" href="{{ route('superadmin.restore') }}">
                        <i class="fas fa-undo me-2"></i> System Restore
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('image.upload') }}">Image Upload</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.early-warnings.index') }}">Early Warnings</a>
                </li>
                <li class="nav-item mt-auto">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-decoration-none w-100 text-start">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @else
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                @yield('content')
            </div>
        </div>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('node_modules/cropperjs/dist/cropper.min.js') }}"></script>
</body>
</html>