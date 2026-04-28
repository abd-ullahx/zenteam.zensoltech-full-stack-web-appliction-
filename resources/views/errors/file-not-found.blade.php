<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Not Found | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .error-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(238, 90, 36, 0.3);
        }
        .error-icon i {
            color: white;
            font-size: 3rem;
        }
        .error-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .error-message {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .file-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #ff6b6b;
        }
        .file-info h6 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .file-info p {
            color: #6c757d;
            margin-bottom: 5px;
        }
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }
        .btn-secondary-custom {
            background: #6c757d;
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-secondary-custom:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8 col-lg-6">
                <div class="error-container p-5">
                    <div class="error-icon">
                        <i class="fas fa-file-exclamation"></i>
                    </div>
                    
                    <h2 class="error-title text-center">File Not Available</h2>
                    
                    <p class="error-message text-center">
                        {{ $error_message }}
                    </p>
                    
                    @if(isset($filename))
                    <div class="file-info">
                        <h6><i class="fas fa-info-circle me-2"></i>File Details</h6>
                        <p><strong>Filename:</strong> {{ $filename }}</p>
                        @if(isset($project_name))
                        <p><strong>Project:</strong> {{ $project_name }}</p>
                        @endif
                    </div>
                    @endif
                    
                    <div class="text-center">
                        <a href="javascript:history.back()" class="btn-back me-3">
                            <i class="fas fa-arrow-left me-2"></i>Go Back
                        </a>
                        <a href="/employee/projects" class="btn-secondary-custom">
                            <i class="fas fa-folder me-2"></i>View Projects
                        </a>
                    </div>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            ZenTeams Project Management System
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
