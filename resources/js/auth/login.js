document.addEventListener('DOMContentLoaded', () => {
    // Toggle Password Visibility
    const toggleBtn = document.querySelector('.toggle-pw');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');

    if (toggleBtn && passwordInput && eyeIcon) {
        let pwVisible = false;
        toggleBtn.addEventListener('click', () => {
            pwVisible = !pwVisible;
            passwordInput.type = pwVisible ? 'text' : 'password';
            
            if (pwVisible) {
                eyeIcon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                eyeIcon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    }

    // Form Validation and Loading State
    const form = document.querySelector('form');
    const loginBtn = document.getElementById('login-btn');
    const passwordError = document.getElementById('password-error');

    if (form && loginBtn && passwordError && passwordInput) {
        form.addEventListener('submit', (e) => {
            const password = passwordInput.value;

            // Reset error
            passwordError.style.display = 'none';
            passwordError.textContent = '';
            passwordInput.classList.remove('border-red-500');

            if (password.length < 6) {
                e.preventDefault();
                passwordError.textContent = 'Kata sandi terlalu pendek! Kata sandi minimal 6 karakter.';
                passwordError.style.display = 'block';
                passwordInput.classList.add('border-red-500');
                passwordInput.focus();
                return false;
            }

            if (password.length > 8) {
                e.preventDefault();
                passwordError.textContent = 'Kata sandi terlalu panjang! Kata sandi maksimal 8 karakter.';
                passwordError.style.display = 'block';
                passwordInput.classList.add('border-red-500');
                passwordInput.focus();
                return false;
            }

            loginBtn.disabled = true;
            loginBtn.textContent = 'Memproses...';
        });
    }
});
