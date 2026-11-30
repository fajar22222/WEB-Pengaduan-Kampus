document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.querySelector('.sidebar');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            var terbuka = sidebar.classList.toggle('open');
            toggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-demo-email]').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('email').value = button.getAttribute('data-demo-email');
            document.getElementById('password').value = button.getAttribute('data-demo-password');
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var field = document.getElementById('password');
            var tampilkan = field.type === 'password';

            field.type = tampilkan ? 'text' : 'password';
            button.setAttribute('data-terlihat', tampilkan ? 'true' : 'false');
            button.setAttribute('aria-pressed', tampilkan ? 'true' : 'false');
            button.setAttribute('aria-label', tampilkan ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    document.querySelectorAll('[data-auth-note-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var catatan = document.querySelector(button.getAttribute('data-auth-note-target'));

            if (!catatan) {
                return;
            }

            var buka = catatan.hasAttribute('hidden');

            catatan.hidden = !buka;
            button.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    });

    var formLogin = document.querySelector('[data-login-form]');

    if (formLogin) {
        formLogin.addEventListener('submit', function () {
            var tombol = formLogin.querySelector('[data-auth-submit]');
            var label = formLogin.querySelector('[data-submit-label]');

            if (!tombol) {
                return;
            }

            tombol.disabled = true;
            tombol.classList.add('is-loading');

            if (label) {
                label.textContent = 'Memproses...';
            }
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });
});
