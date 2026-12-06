document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.querySelector('.sidebar');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            var terbuka = sidebar.classList.toggle('open');
            toggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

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

    var peranSelect = document.querySelector('[data-peran-select]');
    var identitasLabel = document.querySelector('[data-identitas-label]');
    var identitasInput = document.querySelector('[data-identitas-input]');
    var identitasHint = document.querySelector('[data-identitas-hint]');

    if (peranSelect && identitasLabel) {
        var aturIdentitas = function () {
            var peran = peranSelect.value;

            if (peran === 'mahasiswa') {
                identitasLabel.textContent = 'NIM (opsional)';
                if (identitasInput) {
                    identitasInput.setAttribute('placeholder', 'Contoh: 22012345');
                }
                if (identitasHint) {
                    identitasHint.textContent = 'Isi NIM jika ingin memudahkan verifikasi data mahasiswa.';
                }
            } else if (peran === 'dosen') {
                identitasLabel.textContent = 'NIP / NIDN (opsional)';
                if (identitasInput) {
                    identitasInput.setAttribute('placeholder', 'Contoh: 198501012010011001');
                }
                if (identitasHint) {
                    identitasHint.textContent = 'Isi NIP atau NIDN jika ingin memudahkan verifikasi data dosen.';
                }
            } else {
                identitasLabel.textContent = 'Nomor Identitas (opsional)';
                if (identitasInput) {
                    identitasInput.setAttribute('placeholder', 'Contoh: 22012345');
                }
                if (identitasHint) {
                    identitasHint.textContent = 'Pilih peran agar label nomor identitas menyesuaikan.';
                }
            }
        };

        peranSelect.addEventListener('change', aturIdentitas);
        aturIdentitas();
    }

    document.querySelectorAll('[data-lapor-form]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var tombol = form.querySelector('[data-lapor-submit]');
            var label = form.querySelector('[data-lapor-label]');

            if (tombol) {
                tombol.classList.add('is-loading');
                tombol.disabled = true;
            }

            if (label) {
                label.textContent = 'Mengirim...';
            }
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
