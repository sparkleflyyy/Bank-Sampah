document.addEventListener('DOMContentLoaded', () => {
    // Toggle Password Visibility
    const togglePw = (inputId, iconId) => {
        const inp = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (inp && icon) {
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            icon.innerHTML = show
                ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`
                : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        }
    };

    const toggleBtn1 = document.querySelector('[onclick*="password"][onclick*="eye1"]');
    const toggleBtn2 = document.querySelector('[onclick*="password_confirmation"][onclick*="eye2"]');

    // Remove inline onclick attributes to avoid conflicts and register programmatic listeners
    if (toggleBtn1) {
        toggleBtn1.removeAttribute('onclick');
        toggleBtn1.addEventListener('click', () => togglePw('password', 'eye1'));
    }
    if (toggleBtn2) {
        toggleBtn2.removeAttribute('onclick');
        toggleBtn2.addEventListener('click', () => togglePw('password_confirmation', 'eye2'));
    }

    // Phone Validation
    const phoneInput = document.getElementById('phone');
    const showPhoneAlert = (message) => {
        const existing = document.getElementById('phone-alert');
        if (existing) existing.remove();

        const phoneField = phoneInput.closest('.field') || phoneInput.parentElement;
        const alertDiv = document.createElement('div');
        alertDiv.id = 'phone-alert';
        alertDiv.className = 'text-xs text-red-500 mt-1 flex items-center gap-1 bg-red-50 p-2.5 rounded-lg border border-red-200';
        alertDiv.innerHTML = `
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg> 
            <span>${message}</span>
        `;
        phoneField.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.classList.add('transition-opacity', 'duration-300', 'opacity-0');
            setTimeout(() => alertDiv.remove(), 300);
        }, 3000);
    };

    if (phoneInput) {
        phoneInput.removeAttribute('oninput');
        
        phoneInput.addEventListener('input', () => {
            const cleaned = phoneInput.value.replace(/[^0-9]/g, '');
            if (cleaned !== phoneInput.value) {
                phoneInput.value = cleaned;
                showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
            }
            if (phoneInput.value.length > 13) {
                phoneInput.value = phoneInput.value.slice(0, 13);
                showPhoneAlert('Nomor telepon maksimal 13 digit!');
            }
        });

        phoneInput.addEventListener('keypress', (e) => {
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault();
                showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
            }
        });

        phoneInput.addEventListener('paste', (e) => {
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            if (/[^0-9]/.test(pastedText)) {
                e.preventDefault();
                showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
            }
        });
    }

    // Password strength hints & validation
    const passwordInput = document.getElementById('password');
    const pwHint = document.getElementById('pw-hint');
    const showPasswordAlert = (message) => {
        const existing = document.getElementById('pw-alert');
        if (existing) existing.remove();

        const pwField = passwordInput.closest('.field') || passwordInput.parentElement;
        const alertDiv = document.createElement('div');
        alertDiv.id = 'pw-alert';
        alertDiv.className = 'text-xs text-red-500 mt-1 flex items-center gap-1 bg-red-50 p-2.5 rounded-lg border border-red-200';
        alertDiv.innerHTML = `
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg> 
            <span>${message}</span>
        `;
        pwField.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.classList.add('transition-opacity', 'duration-300', 'opacity-0');
            setTimeout(() => alertDiv.remove(), 300);
        }, 3000);
    };

    if (passwordInput && pwHint) {
        passwordInput.removeAttribute('oninput');
        
        passwordInput.addEventListener('input', () => {
            const len = passwordInput.value.length;

            const existing = document.getElementById('pw-alert');
            if (existing) existing.remove();

            if (len === 0) {
                pwHint.textContent = 'Kata sandi harus 6-8 karakter';
                pwHint.className = 'text-xs text-gray-500 mt-1';
            } else if (len < 6) {
                pwHint.textContent = `Kata sandi minimal 6 karakter (${len}/6)`;
                pwHint.className = 'text-xs text-red-500 mt-1';
            } else if (len >= 6 && len <= 8) {
                pwHint.textContent = `Kata sandi valid ✓ (${len}/8)`;
                pwHint.className = 'text-xs text-green-600 mt-1';
            }

            if (len > 8) {
                passwordInput.value = passwordInput.value.slice(0, 8);
                showPasswordAlert('Kata sandi maksimal 8 karakter!');
                pwHint.textContent = 'Kata sandi valid ✓ (8/8)';
                pwHint.className = 'text-xs text-green-600 mt-1';
            }
        });
    }

    // Submit Validation
    const form = document.querySelector('form');
    const regBtn = document.getElementById('reg-btn');

    if (form && regBtn) {
        form.addEventListener('submit', (e) => {
            const name = document.getElementById('name').value.trim();
            const phone = phoneInput ? phoneInput.value.trim() : '';
            const email = document.getElementById('email').value.trim();
            const address = document.getElementById('address') ? document.getElementById('address').value.trim() : '';
            const password = passwordInput ? passwordInput.value : '';
            const confirm = document.getElementById('password_confirmation') ? document.getElementById('password_confirmation').value : '';

            const nameErr = document.getElementById('name-error');
            const phoneErr = document.getElementById('phone-error');
            const emailErr = document.getElementById('email-error');
            const addressErr = document.getElementById('address-error');
            const passwordErr = document.getElementById('password-error');
            const confirmErr = document.getElementById('confirm-error');

            // Reset errors
            [nameErr, phoneErr, emailErr, addressErr, passwordErr, confirmErr].forEach(el => {
                if (el) {
                    el.style.display = 'none';
                    el.textContent = '';
                }
            });

            let hasError = false;

            if (!name) {
                if (nameErr) {
                    nameErr.textContent = 'Nama lengkap wajib diisi.';
                    nameErr.style.display = 'block';
                }
                hasError = true;
            }

            if (phone && !/^[0-9]+$/.test(phone)) {
                if (phoneErr) {
                    phoneErr.textContent = 'Nomor telepon hanya boleh berisi angka.';
                    phoneErr.style.display = 'block';
                }
                hasError = true;
            }

            if (!email) {
                if (emailErr) {
                    emailErr.textContent = 'Email wajib diisi.';
                    emailErr.style.display = 'block';
                }
                hasError = true;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                if (emailErr) {
                    emailErr.textContent = 'Format email tidak valid.';
                    emailErr.style.display = 'block';
                }
                hasError = true;
            }

            if (password.length < 6) {
                if (passwordErr) {
                    passwordErr.textContent = 'Kata sandi terlalu pendek! Minimal 6 karakter.';
                    passwordErr.style.display = 'block';
                }
                hasError = true;
            } else if (password.length > 8) {
                if (passwordErr) {
                    passwordErr.textContent = 'Kata sandi terlalu panjang! Maksimal 8 karakter.';
                    passwordErr.style.display = 'block';
                }
                hasError = true;
            }

            if (password !== confirm) {
                if (confirmErr) {
                    confirmErr.textContent = 'Konfirmasi kata sandi tidak cocok.';
                    confirmErr.style.display = 'block';
                }
                hasError = true;
            }

            if (hasError) {
                e.preventDefault();
                return false;
            }

            regBtn.disabled = true;
            regBtn.textContent = 'Memproses...';
        });
    }
});
