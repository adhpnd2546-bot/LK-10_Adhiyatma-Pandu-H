<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>WorkOS AuthKit | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" crossorigin="anonymous" />
    <style>
        body {
            font-family: 'Source Sans 3', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
            color: #6366f1;
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
        }
        .nav-link {
            color: #495057;
            font-weight: 500;
            border-radius: 4px;
            padding: 10px 15px;
            margin-bottom: 5px;
        }
        .nav-link:hover, .nav-link.active {
            background-color: #f1f3f5;
            color: #6366f1;
        }
        .nav-link.active {
            font-weight: 600;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f3f5;
            font-weight: 600;
            padding: 15px 20px;
        }
        .badge-role {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 600;
        }
        .badge-admin { background-color: #f8d7da; color: #842029; }
        .badge-staff { background-color: #cff4fc; color: #087990; }
        .badge-customer { background-color: #e2e3e5; color: #41464b; }
        .api-console {
            background-color: #1e1e1e;
            color: #39c05e;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            max-height: 250px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand d-flex align-items-center gap-2">
                <i class="bi bi-shield-check fs-4"></i>
                <span>WorkOS <b>AuthKit</b></span>
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3 text-muted">
                        <i class="bi bi-person-circle me-1"></i>
                        Logged in as: <strong class="text-dark">{{ Auth::user()->name }}</strong>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
                <div class="d-flex flex-column h-100">
                    <h6 class="text-muted text-uppercase font-size-11 mb-3">Navigation</h6>
                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>

                        <!-- Role-based sidebars -->
                        @if (Auth::user()->role === 'admin')
                            <h6 class="text-muted text-uppercase font-size-11 mt-4 mb-2">Admin Panel</h6>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-people-fill me-2"></i> Manage System
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-muted" href="#" onclick="alert('Demo placeholder!'); return false;">
                                    <i class="bi bi-gear-fill me-2"></i> Settings
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role === 'admin' || Auth::user()->role === 'staff')
                            <h6 class="text-muted text-uppercase font-size-11 mt-4 mb-2">Staff Operations</h6>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.dashboard') }}">
                                    <i class="bi bi-journal-text me-2"></i> Manage Content
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role === 'customer')
                            <h6 class="text-muted text-uppercase font-size-11 mt-4 mb-2">Customer Space</h6>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('customer.dashboard') }}">
                                    <i class="bi bi-cart-fill me-2"></i> My Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-muted" href="#" onclick="alert('Demo placeholder!'); return false;">
                                    <i class="bi bi-heart-fill me-2"></i> Wishlist
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-md-9 col-lg-10 p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <div>
                        Current Route: 
                        <span class="badge bg-secondary font-monospace" style="font-size: 14px;">
                            {{ Request::path() }}
                        </span>
                    </div>
                </div>

                <div class="row">
                    <!-- Profile Info -->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                                User Profile Details
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <tbody>
                                            <tr>
                                                <th class="w-25 text-muted">Name</th>
                                                <td><strong>{{ Auth::user()->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Email</th>
                                                <td><code>{{ Auth::user()->email }}</code></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Role</th>
                                                <td>
                                                    <span class="badge-role badge-{{ Auth::user()->role }}">
                                                        {{ strtoupper(Auth::user()->role) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">WorkOS ID</th>
                                                <td>
                                                    <span class="font-monospace text-secondary" style="font-size: 13px;">
                                                        {{ Auth::user()->workos_id }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Role-based Access Demonstration -->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <i class="bi bi-shield-lock-fill me-2 text-warning"></i>
                                Role-Based Access Protection
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3" style="font-size: 14px;">
                                    This dashboard demonstrates role-based route middleware. Try accessing the endpoints below:
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-shield-lock-fill me-2"></i> Admin Endpoint (/admin/dashboard)</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                    <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-person-badge-fill me-2"></i> Staff Endpoint (/staff/dashboard)</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                    <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-dark d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-person-fill me-2"></i> Customer Endpoint (/customer/dashboard)</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- API Consumption Console -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-cpu-fill me-2 text-success"></i>
                            Consume JSON API Endpoint
                        </span>
                        <button id="btnFetchApi" class="btn btn-success btn-sm">
                            <i class="bi bi-play-fill me-1"></i> Get JSON API Data
                        </button>
                    </div>
                    <div class="card-body">
                        <p class="text-muted" style="font-size: 14px;">
                            Click the button above to execute a secure fetch request to <code>/api/user</code> endpoint, demonstrating authentication and secure API delivery.
                        </p>
                        <div id="apiConsole" class="api-console">
                            Console idle. Click "Get JSON API Data" to fetch...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script>
        document.getElementById('btnFetchApi').addEventListener('click', async () => {
            const consoleEl = document.getElementById('apiConsole');
            consoleEl.innerText = 'Connecting to /api/user...\n';

            try {
                const response = await fetch('/api/user', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                consoleEl.innerText = JSON.stringify(data, null, 4);
            } catch (error) {
                consoleEl.innerText = `[ERROR] Failed to fetch API:\n${error.message}`;
                consoleEl.style.color = '#ff6b6b';
            }
        });
    </script>
</body>
</html>
