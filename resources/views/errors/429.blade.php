<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 - Too Many Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #F0F2F7; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-container { text-align: center; max-width: 600px; padding: 2rem; background: white; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1); }
        .error-code { font-size: 6rem; font-weight: 700; color: #ffc107; margin-bottom: 1rem; }
        .brand-logo { margin-bottom: 2rem; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="brand-logo">
            <img src="{{ asset('images/zenteams.png') }}" alt="ZenTeams" height="60">
        </div>
        <div class="error-code">429</div>
        <h2 class="h4 mb-3">Too Many Requests</h2>
        <div class="alert alert-warning mb-4">
            <p class="mb-0">You have made too many requests. For security reasons, we limit the number of login attempts. Please wait a moment and try again.</p>
        </div>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-primary px-4">
                <i class="fas fa-sign-in-alt me-2"></i>Back to Login
            </a>
        </div>
    </div>
</body>
</html>
