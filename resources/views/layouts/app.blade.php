<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #fdf6ec;
            /* cream hangat */
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            min-width: 220px;
            max-width: 220px;
            background: linear-gradient(180deg, #e8d9c5, #f5eee0);
            /* coklat soft gradient */
            color: #4a3f2b;
            min-height: 100vh;
            transition: all 0.3s;
            padding-top: 20px;
        }

        .sidebar h4 {
            font-weight: 600;
            color: #4a3f2b;
        }

        .sidebar a {
            color: #4a3f2b;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 10px;
            margin: 4px 12px;
            transition: all 0.2s;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background-color: #d6c1a3;
            /* hover coklat hangat */
            color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* Content */
        .content {
            margin-left: 220px;
            padding: 25px;
            transition: margin-left 0.3s;
        }

        /* Topbar */
        .navbar {
            border-radius: 12px;
            background: linear-gradient(90deg, #f5eee0, #fdf6ec);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 12px 20px;
            color: #4a3f2b;
        }

        /* Cards */
        .card {
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            background: linear-gradient(135deg, #f5eee0, #fdf6ec);
        }

        /* Buttons */
        .btn-primary {
            background-color: #c9a66b;
            border-color: #c9a66b;
            color: #fff;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #b7954f;
            border-color: #b7954f;
        }

        .btn-warning {
            background-color: #e0cda9;
            border-color: #e0cda9;
            color: #fff;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-warning:hover {
            background-color: #d2b87b;
            border-color: #d2b87b;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -220px;
                top: 0;
                z-index: 1000;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column position-fixed" id="sidebar">
        <h4 class="text-center py-3 mb-4">Admin Gudang</h4>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('products.index') }}"
            class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Produk</a>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container-fluid">
                <button class="btn btn-outline-dark d-md-none" id="toggleSidebar">☰</button>
                <span class="navbar-brand mb-0 h4 fw-bold">Dashboard Admin Gudang</span>
            </div>
        </nav>

        <!-- Page Content -->
        @yield('content')
    </div>

    <script>
        const toggleButton = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>