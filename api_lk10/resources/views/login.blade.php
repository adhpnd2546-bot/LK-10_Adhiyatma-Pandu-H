<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>WorkOS AuthKit | Sign In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" crossorigin="anonymous" />
    <style>
        body {
            font-family: 'Source Sans 3', sans-serif;
            background-color: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            width: 400px;
            max-width: 90%;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
            text-align: center;
            padding: 24px;
            border-radius: 8px 8px 0 0;
        }
        .workos-logo {
            font-weight: 700;
            font-size: 24px;
            color: #6366f1; /* Indigo color representing WorkOS */
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-workos {
            background-color: #6366f1;
            color: #ffffff;
            font-weight: 600;
            padding: 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .btn-workos:hover {
            background-color: #4f46e5;
            color: #ffffff;
            box-shadow: 0 4px 6px rgba(99, 102, 241, 0.2);
        }
        .btn-google {
            background-color: #ffffff;
            color: #3c4043;
            border: 1px solid #dadce0;
            font-weight: 600;
            padding: 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .btn-google:hover {
            background-color: #f8f9fa;
            color: #202124;
            border-color: #c3c4c7;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .btn-bypass {
            font-weight: 600;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="card">
            <div class="card-header">
                <a href="#" class="workos-logo">
                    <i class="bi bi-shield-check"></i>
                    <span>WorkOS <b>AuthKit</b></span>
                </a>
                <p class="text-muted mb-0 mt-2">Sign in to start your secure session</p>
            </div>
            <div class="card-body p-4">
                <!-- Session Alerts -->
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Official Connections -->
                <div class="d-grid gap-2 mb-4">
                    <a href="{{ route('login.workos') }}" class="btn btn-workos d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Sign In with WorkOS AuthKit
                    </a>
                    <a href="{{ route('login.google') }}" class="btn btn-google d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-google text-danger"></i>
                        Sign In with Google
                    </a>
                </div>

                <div class="text-center position-relative my-4">
                    <hr class="text-muted">
                    <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted" style="font-size: 12px; font-weight: 600; letter-spacing: 1px;">DEVELOPER ZONE</span>
                </div>

                <!-- Developer bypass login -->
                <div class="card border border-warning border-opacity-50 bg-warning bg-opacity-10 p-3">
                    <div class="d-flex align-items-center gap-2 mb-2 text-warning-emphasis">
                        <i class="bi bi-terminal-fill fs-5"></i>
                        <span class="fw-bold" style="font-size: 14px;">Local Bypass Sign-In</span>
                    </div>
                    <p class="text-muted mb-3" style="font-size: 12px; line-height: 1.4;">
                        Select a role below to simulate authentication without WorkOS API credentials:
                    </p>

                    <form action="{{ route('login.bypass') }}" method="POST" class="d-grid gap-2">
                        @csrf
                        <div class="row g-2">
                            <div class="col-4">
                                <button type="submit" name="role" value="admin" class="btn btn-outline-danger btn-bypass w-100 d-flex flex-column align-items-center">
                                    <i class="bi bi-shield-lock-fill mb-1"></i> Admin
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="submit" name="role" value="staff" class="btn btn-outline-primary btn-bypass w-100 d-flex flex-column align-items-center">
                                    <i class="bi bi-person-badge-fill mb-1"></i> Staff
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="submit" name="role" value="customer" class="btn btn-outline-dark btn-bypass w-100 d-flex flex-column align-items-center">
                                    <i class="bi bi-person-fill mb-1"></i> Customer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <p class="text-center text-muted mt-3" style="font-size: 12px;">
            Praktikum Keamanan Web &copy; 2026. S1 Informatika.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
