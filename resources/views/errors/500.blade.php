<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>500 - Server Error</title>
    <style>
        body { background: #F0F2F7; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-container { text-align: center; }
        .error-code { font-size: 8rem; font-weight: 700; color: #ffc107; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">500</div>
        <h2 class="h3 mb-3">Server Error</h2>
        <p class="text-secondary mb-4">Something went wrong on our end. Please try again later.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ url()->previous() }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
            <button onclick="location.reload()" class="btn btn-outline-secondary">
                <i class="fas fa-redo me-2"></i>Reload
            </button>
        </div>
    </div>
</body>
</html>
