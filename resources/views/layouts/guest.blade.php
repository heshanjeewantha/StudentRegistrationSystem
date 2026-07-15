<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Student Registration System') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

        <style>
            body { font-family: 'Inter', sans-serif; background: #f8fafc; }

            .guest-card {
                background: #fff;
                border-radius: 1rem;
                box-shadow: 0 8px 32px rgba(99,102,241,.10);
                border: 1px solid #e2e8f0;
                padding: 2.5rem 2rem;
            }
            .guest-logo {
                width: 56px; height: 56px;
                background: linear-gradient(135deg, #6366f1, #4f46e5);
                border-radius: .75rem;
                display: flex; align-items: center; justify-content: center;
                margin: 0 auto 1.25rem;
            }
            .guest-logo i { color: #fff; font-size: 1.6rem; }

            .form-control:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99,102,241,.12);
            }
            .btn-primary { background: #6366f1; border-color: #4f46e5; }
            .btn-primary:hover { background: #4f46e5; border-color: #4338ca; }

            label { font-size: .85rem; font-weight: 600; color: #64748b; }
        </style>
    </head>
    <body>
        <div class="min-vh-100 d-flex flex-column align-items-center justify-content-center p-3">
            <div class="mb-4 text-center">
                <div class="guest-logo">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;">EduReg</h1>
                <p style="font-size:.8rem;color:#94a3b8;margin:0;">Student Registration System</p>
            </div>

            <div class="guest-card w-100" style="max-width:420px;">
                {{ $slot }}
            </div>
        </div>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
