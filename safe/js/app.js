document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const field = button.closest('.password-field');
            const input = field ? field.querySelector('input') : null;
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');

            const icon = button.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
            }

            input.focus();
        });
    });

    document.querySelectorAll('form[data-password-form]').forEach((form) => {
        const original = form.querySelector('input[name="password"], input[name="new_password"]');
        const confirmation = form.querySelector('[data-password-confirm]');
        if (!original || !confirmation) return;

        const validate = () => {
            const mismatch = confirmation.value !== '' && confirmation.value !== original.value;
            confirmation.setCustomValidity(mismatch ? 'Las contraseñas no coinciden' : '');
        };

        original.addEventListener('input', validate);
        confirmation.addEventListener('input', validate);
    });

    const historySearch = document.getElementById('historySearch');
    if (historySearch) {
        const rows = Array.from(document.querySelectorAll('tbody tr[data-search]'));
        const count = document.getElementById('historyCount');

        const applyFilter = () => {
            const term = historySearch.value.trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const match = term === '' || (row.dataset.search || '').includes(term);
                row.hidden = !match;
                if (match) visible += 1;
            });

            if (count) {
                count.textContent = `${visible} de ${rows.length} registro(s)`;
            }
        };

        historySearch.addEventListener('input', applyFilter);
        applyFilter();
    }
});
