<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Salon System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #a0195e 0%, #d63384 50%, #f472b6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .auth-header {
            background: linear-gradient(135deg, #a0195e, #d63384);
            padding: 2rem;
            text-align: center;
            color: #fff;
        }
        .auth-header h4 { font-weight: 700; margin: 0.5rem 0 0; }
        .auth-body { padding: 2rem; }
        .form-control:focus { border-color: #d63384; box-shadow: 0 0 0 0.2rem rgba(214,51,132,0.2); }
        .btn-primary {
            background: linear-gradient(135deg, #a0195e, #d63384);
            border: none;
            padding: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .btn-primary:hover { background: linear-gradient(135deg, #80144a, #b5267a); }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <div style="font-size:3rem;"><i class="bi bi-scissors"></i></div>
        <h4>NailSalon Pro</h4>
        <small style="opacity:0.8;">Management System</small>
    </div>
    <div class="auth-body">
        {{ $slot }}
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>