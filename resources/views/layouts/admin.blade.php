<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Optional: FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar {
            min-width: 200px;
            max-width: 200px;
            background: #1f2937;
            color: #fff;
            min-height: 100vh;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #374151;
            border-radius: 5px;
        }

        .content {
            flex: 1;
            padding: 20px;
            background: #f3f4f6;
        }

        .navbar-custom {
            background: #111827;
            color: #fff;
        }

        .navbar-custom a {
            color: #fff;
        }

        .back-btn {
            background-color: #1d4ed8;
            /* أزرق واضح */
            color: #fff;
            font-weight: 500;
            font-size: 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #2563eb;
            /* أزرق أفتح عند hover */
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
    </style>
    @stack('styles')
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h3 class="text-center">Admin Panel</h3>
            <hr class="text-secondary">
            <ul class="nav flex-column">


                <li class="nav-item mb-1">
                    <a href="{{ route('admin.collections.create') }}" class="nav-link"><i class="fa fa-cog me-2"></i>
                        Collections</a>
                </li>
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.products.create') }}" class="nav-link"><i class="fa fa-cog me-2"></i>
                        Products</a>
                </li>
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link"><i class="fa fa-cog me-2"></i>
                        Orders</a>
                </li>
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.hero.edit') }}" class="nav-link"><i class="fa fa-cog me-2"></i>
                        Site Cover Image</a>
                </li>

            </ul>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1">

            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-custom px-3">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">@yield('title', 'Dashboard')</span>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Admin</span>
                    </div>
                </div>
            </nav>
            {{-- Back to Client View Button --}}
            <div class="mb-4">

                <!-- Content -->
                <div class="content">
                    <a href="{{ route('home') }}" class="back-btn d-inline-flex align-items-center px-4 py-2 mb-3">
                        <i class="fa fa-arrow-left me-2"></i> Back to Client View
                    </a>
                    @yield('content')
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
</body>

</html>
