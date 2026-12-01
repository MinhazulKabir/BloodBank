<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'BloodBank') . ' — Account')</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(15, 23, 42, 0.86) 0%, rgba(127, 29, 29, 0.78) 100%),
                url("{{ asset('assets/img/redback.jpg') }}") center / cover no-repeat fixed;
        }
        .bb-auth-card {
            width: 100%;
            max-width: 450px;
            background: rgba(17, 24, 39, 0.88);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 1.25rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.55);
            color: #f8fafc;
        }
        .bb-auth-card .form-control {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.18);
            color: #fff;
        }
        .bb-auth-card .form-control::placeholder {
            color: rgba(226, 232, 240, 0.55);
        }
        .bb-auth-card .form-control:focus {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: #ef4444;
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(239, 68, 68, 0.25);
        }
    </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center py-4 px-3">
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
