document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('#otp-boxes input');
    const verifyBtn = document.getElementById('verify-btn');
    const otpHidden = document.getElementById('otp-hidden');

    const checkComplete = () => {
        const code = [...inputs].map(i => i.value).join('');
        if (otpHidden) otpHidden.value = code;
        if (verifyBtn) verifyBtn.disabled = code.length < 6;
    };

    if (inputs.length > 0) {
        inputs.forEach((inp, i) => {
            inp.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '').slice(-1);
                e.target.value = val;
                if (val && i < 5) {
                    inputs[i + 1].focus();
                }
                inp.classList.toggle('filled', !!val);
                // Also add/remove Tailwind styling classes if we want
                if (val) {
                    inp.classList.add('border-green-600', 'bg-white');
                    inp.classList.remove('border-gray-300', 'bg-gray-50');
                } else {
                    inp.classList.remove('border-green-600', 'bg-white');
                    inp.classList.add('border-gray-300', 'bg-gray-50');
                }
                checkComplete();
            });

            inp.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !inp.value && i > 0) {
                    inputs[i - 1].value = '';
                    inputs[i - 1].classList.remove('filled', 'border-green-600', 'bg-white');
                    inputs[i - 1].classList.add('border-gray-300', 'bg-gray-50');
                    inputs[i - 1].focus();
                    checkComplete();
                }
            });

            inp.addEventListener('paste', (e) => {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                text.split('').forEach((ch, j) => {
                    if (inputs[j]) {
                        inputs[j].value = ch;
                        inputs[j].classList.add('filled', 'border-green-600', 'bg-white');
                        inputs[j].classList.remove('border-gray-300', 'bg-gray-50');
                    }
                });
                const focusIdx = Math.min(text.length, 5);
                if (inputs[focusIdx]) {
                    inputs[focusIdx].focus();
                }
                checkComplete();
            });
        });
    }

    // Countdown Timer
    let total = 3 * 60;
    const display = document.getElementById('countdown');
    const resendBtn = document.getElementById('resend-btn');

    if (display) {
        const timer = setInterval(() => {
            total--;
            const m = String(Math.floor(total / 60)).padStart(2, '0');
            const s = String(total % 60).padStart(2, '0');
            display.textContent = `${m}:${s}`;
            
            if (total <= 0) {
                clearInterval(timer);
                display.textContent = 'Kedaluwarsa';
                display.style.color = '#ef4444'; // Tailwind text-red-500 equivalent
                if (verifyBtn) verifyBtn.disabled = true;
                if (resendBtn) resendBtn.disabled = false;
            }
        }, 1000);

        // Auto-enable resend after 60s
        setTimeout(() => {
            if (resendBtn) resendBtn.disabled = false;
        }, 60000);
    }

    const otpForm = document.getElementById('otp-form');
    if (otpForm && verifyBtn) {
        otpForm.addEventListener('submit', () => {
            verifyBtn.disabled = true;
            verifyBtn.textContent = 'Memverifikasi...';
        });
    }
});
