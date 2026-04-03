<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .otp-container {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
        }
        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin: 0 5px;
        }
        .otp-input:focus {
            border-color: #0d6efd;
            outline: none;
        }
        .timer {
            color: #6c757d;
            font-size: 14px;
        }
        .email-display {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-shield-alt fa-3x text-primary"></i>
            </div>
            <h4 class="fw-bold">Verify Your Identity</h4>
            <p class="text-secondary">Enter the 6-digit code sent to your email</p>
        </div>

        <div class="email-display text-center">
            <i class="fas fa-envelope me-2"></i>
            <span id="userEmail">{{ session('otp_email', 'Loading...') }}</span>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-3">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <input type="hidden" name="email" value="{{ session('otp_email') }}">
            
            <div class="d-flex justify-content-center mb-4">
                <input type="text" name="otp" class="form-control form-control-lg text-center" 
                       style="font-size: 24px; letter-spacing: 10px; width: 200px;" 
                       maxlength="6" placeholder="______" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                <i class="fas fa-check-circle me-2"></i>Verify & Continue
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="timer mb-2">Code expires in <span id="countdown">10:00</span></p>
            <button type="button" id="resendBtn" class="btn btn-link text-decoration-none" disabled>
                <i class="fas fa-redo me-1"></i>Resend Code
            </button>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // OTP Input handling
        const otpInputs = document.querySelectorAll('.otp-input');
        const fullOtpInput = document.getElementById('fullOtp');

        function updateFullOtp() {
            let otp = '';
            otpInputs.forEach(input => {
                otp += input.value;
            });
            fullOtpInput.value = otp;
        }

        otpInputs.forEach((input, index) => {
            // Auto-focus next field on input
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1) {
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                }
                updateFullOtp();
            });

            // Handle backspace to go to previous field
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            // Handle paste
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                pastedData.split('').forEach((char, i) => {
                    if (otpInputs[i]) otpInputs[i].value = char;
                });
                updateFullOtp();
                if (otpInputs[pastedData.length - 1]) {
                    otpInputs[pastedData.length - 1].focus();
                }
            });

            // Focus first input on load
            if (index === 0) {
                input.focus();
            }
        });

        // Ensure OTP is updated before form submission
        document.querySelector('form').addEventListener('submit', function() {
            updateFullOtp();
        });

        // Countdown timer
        let timeLeft = 600;
        const countdownEl = document.getElementById('countdown');
        const resendBtn = document.getElementById('resendBtn');

        const timer = setInterval(() => {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            countdownEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            if (timeLeft <= 0) {
                clearInterval(timer);
                countdownEl.textContent = 'Expired';
                resendBtn.disabled = false;
            }
        }, 1000);
    </script>
</body>
</html>
