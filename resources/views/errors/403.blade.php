<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #F0F2F7; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-container { text-align: center; max-width: 600px; padding: 2rem; background: white; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1); }
        .error-code { font-size: 6rem; font-weight: 700; color: #dc3545; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">403</div>
        <h2 class="h4 mb-3">Access Denied</h2>
        <p class="text-secondary mb-4">You don't have permission to access this resource.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ url('/') }}" class="btn btn-primary px-4">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
            <button onclick="history.back()" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </button>
        </div>
    </div>
</body>
</html>
