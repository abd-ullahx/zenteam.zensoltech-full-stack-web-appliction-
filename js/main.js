// Main JavaScript for Login Page
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const passwordInput = this.parentElement.querySelector('input[type="password"]');
            const isPassword = passwordInput.type === 'password';
            
            passwordInput.type = isPassword ? 'text' : 'password';
            
            // Update icon
            if (isPassword) {
                this.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3.98 8.223A10.477 10.477 0 001.934 12C3.742 14.326 7.523 16.5 12 16.5c.646 0 1.279-.05 1.89-.149M4.5 19.5l15-15m-4.5 0l3.039 3.039M19.5 19.5L4.5 4.5m7.5 7.5c.647 0 1.279-.05 1.89-.149"/>
                    </svg>
                `;
            } else {
                this.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 12C3.75 7.5 7.5 4.5 12 4.5s8.25 3 9.75 7.5
                                   c-1.5 4.5-5.25 7.5-9.75 7.5S3.75 16.5 2.25 12z"/>
                        <circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                `;
            }
        });
    });
    
    // Form validation
    const loginForm = document.querySelector('form[method="POST"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            // Basic validation
            if (!emailInput.value.trim()) {
                showError(emailInput, 'Email is required');
                e.preventDefault();
                return;
            }
            
            if (!passwordInput.value.trim()) {
                showError(passwordInput, 'Password is required');
                e.preventDefault();
                return;
            }
            
            if (passwordInput.value.length < 8) {
                showError(passwordInput, 'Password must be at least 8 characters');
                e.preventDefault();
                return;
            }
        });
    }
    
    // Clear errors on input
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            clearError(this);
        });
    });
});

function showError(input, message) {
    clearError(input);
    input.classList.add('is-invalid');
    
    const errorSpan = document.createElement('span');
    errorSpan.className = 'field-error';
    errorSpan.textContent = message;
    
    input.parentElement.appendChild(errorSpan);
}

function clearError(input) {
    input.classList.remove('is-invalid');
    const existingError = input.parentElement.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}
