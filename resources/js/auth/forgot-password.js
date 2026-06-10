document.addEventListener('DOMContentLoaded', () => {
    const newPasswordInput = document.getElementById('new-password');
    const pwHint = document.getElementById('pw-hint');

    const showPwAlert = (message) => {
        const existing = document.getElementById('pw-alert');
        if (existing) existing.remove();

        const pwField = newPasswordInput.closest('.form-group') || newPasswordInput.parentElement;
        const alertDiv = document.createElement('div');
        alertDiv.id = 'pw-alert';
        alertDiv.className = 'text-xs text-red-500 mt-1 flex items-center gap-1 bg-red-50 p-2.5 rounded-lg border border-red-200';
        alertDiv.innerHTML = `
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="#d32f2f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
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

    if (newPasswordInput && pwHint) {
        newPasswordInput.removeAttribute('oninput');
        
        newPasswordInput.addEventListener('input', () => {
            const len = newPasswordInput.value.length;

            const existing = document.getElementById('pw-alert');
            if (existing) existing.remove();

            if (len === 0) {
                pwHint.textContent = 'Password harus 6-8 karakter';
                pwHint.className = 'text-xs text-gray-500 mt-1';
            } else if (len < 6) {
                pwHint.textContent = `Password minimal 6 karakter (${len}/6)`;
                pwHint.className = 'text-xs text-red-500 mt-1';
            } else if (len >= 6 && len <= 8) {
                pwHint.textContent = `Password valid ✓ (${len}/8)`;
                pwHint.className = 'text-xs text-green-600 mt-1';
            }

            if (len > 8) {
                newPasswordInput.value = newPasswordInput.value.slice(0, 8);
                showPwAlert('Password maksimal 8 karakter!');
                pwHint.textContent = 'Password valid ✓ (8/8)';
                pwHint.className = 'text-xs text-green-600 mt-1';
            }
        });
    }
});
