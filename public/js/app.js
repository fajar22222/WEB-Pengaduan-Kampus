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

    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });
});
