// YourLibrary — interaksi sisi klien (validasi form, tampil/sembunyi password, konfirmasi hapus)
document.addEventListener('DOMContentLoaded', () => {
    // Tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.togglePassword);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    // Konfirmasi sebelum aksi yang menghapus / mengubah status
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // Validasi form sebelum dikirim (server tetap memvalidasi ulang)
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        const setError = (field, message) => {
            let fb = field.parentElement.querySelector('.js-feedback');
            if (!message) {
                field.classList.remove('is-invalid');
                if (fb) fb.remove();
                return;
            }
            field.classList.add('is-invalid');
            if (!fb) {
                fb = document.createElement('div');
                fb.className = 'invalid-feedback d-block js-feedback';
                field.insertAdjacentElement('afterend', fb);
                if (field.parentElement.classList.contains('input-eye')) field.parentElement.appendChild(fb);
            }
            fb.textContent = message;
        };

        const check = (field) => {
            const v = field.value.trim();
            if (field.required && v === '') return 'Kolom ini wajib diisi.';
            if (field.type === 'email' && v !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Format email tidak valid.';
            if (field.name === 'password' && field.value !== '' && field.closest('form').action.includes('register') && field.value.length < 8) return 'Password minimal 8 karakter.';
            if (field.name === 'confirm' && field.value !== form.querySelector('[name="password"]').value) return 'Konfirmasi password tidak sama.';
            if (field.type === 'number' && v !== '') {
                if (field.min !== '' && Number(v) < Number(field.min)) return 'Nilai minimal ' + field.min + '.';
                if (field.max !== '' && Number(v) > Number(field.max)) return 'Nilai maksimal ' + field.max + '.';
            }
            return '';
        };

        const fields = form.querySelectorAll('input:not([type=hidden]), select, textarea');
        fields.forEach((f) => f.addEventListener('blur', () => setError(f, check(f))));

        form.addEventListener('submit', (e) => {
            let firstBad = null;
            fields.forEach((f) => {
                const msg = check(f);
                setError(f, msg);
                if (msg && !firstBad) firstBad = f;
            });
            if (firstBad) {
                e.preventDefault();
                firstBad.focus();
            }
        });
    });
});
