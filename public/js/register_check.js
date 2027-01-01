(function () {
    'use strict';

    // ---------------------------------------------------------------
    // Nome de utilizador: campo vermelho + "já existe uma conta"
    // ---------------------------------------------------------------
    var nameInput = document.getElementById('reg-name');
    if (nameInput) {
        var msg = document.getElementById('reg-name-error');
        if (!msg) {
            msg = document.createElement('span');
            msg.id = 'reg-name-error';
            msg.className = 'nf-field-error';
            msg.setAttribute('role', 'alert');
            msg.style.display = 'none';
            nameInput.parentNode.insertBefore(msg, nameInput.nextSibling);
        }
        var takenText = nameInput.getAttribute('data-msg-taken') || 'Já existe uma conta com esse nome.';
        var timer = null;
        var lastChecked = null;

        var markTaken = function (taken) {
            if (taken) {
                nameInput.classList.add('is-taken');
                nameInput.setAttribute('aria-invalid', 'true');
                msg.textContent = takenText;
                msg.style.display = 'block';
            } else {
                nameInput.classList.remove('is-taken');
                nameInput.removeAttribute('aria-invalid');
                msg.textContent = '';
                msg.style.display = 'none';
            }
        };

        var checkName = function () {
            var v = (nameInput.value || '').trim();
            if (lastChecked === v) { return; }
            lastChecked = v;
            if (v.length < 4 || v.length > 24) {
                markTaken(false);
                return;
            }
            fetch('ajax/check_username.php?name=' + encodeURIComponent(v), { credentials: 'same-origin' })
                .then(function (r) {
                    if (r.status === 429) { return null; }
                    return r.json();
                })
                .then(function (data) {
                    if (!data || (nameInput.value || '').trim() !== v) { return; }
                    markTaken(!!(data.valid && data.taken));
                })
                .catch(function () {});
        };

        if (nameInput.getAttribute('data-taken') === '1') {
            markTaken(true);
        }
        nameInput.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(checkName, 300);
        });
        nameInput.addEventListener('blur', function () {
            clearTimeout(timer);
            checkName();
        });
    }

    // ---------------------------------------------------------------
    // E-mail: campo vermelho + indicar o utilizador que já o usa
    // ---------------------------------------------------------------
    var emailInput = document.getElementById('reg-email');
    if (emailInput) {
        var eMsg = document.getElementById('reg-email-error');
        if (!eMsg) {
            eMsg = document.createElement('span');
            eMsg.id = 'reg-email-error';
            eMsg.className = 'nf-field-error';
            eMsg.setAttribute('role', 'alert');
            eMsg.style.display = 'none';
            emailInput.parentNode.insertBefore(eMsg, emailInput.nextSibling);
        }
        var emailTpl = emailInput.getAttribute('data-msg-taken-email') || 'O E-mail encontra-se em uso!';
        var eTimer = null;
        var eLast = null;

        var markEmailTaken = function (taken) {
            if (taken) {
                emailInput.classList.add('is-taken');
                emailInput.setAttribute('aria-invalid', 'true');
                eMsg.textContent = emailTpl;
                eMsg.style.display = 'block';
            } else {
                emailInput.classList.remove('is-taken');
                emailInput.removeAttribute('aria-invalid');
                eMsg.textContent = '';
                eMsg.style.display = 'none';
            }
        };

        var checkEmail = function () {
            var v = (emailInput.value || '').trim().toLowerCase();
            if (eLast === v) { return; }
            eLast = v;
            if (v === '' || v.indexOf('@') < 1) {
                markEmailTaken(false);
                return;
            }
            fetch('ajax/check_email.php?email=' + encodeURIComponent(v), { credentials: 'same-origin' })
                .then(function (r) {
                    if (r.status === 429) { return null; }
                    return r.json();
                })
                .then(function (data) {
                    if (!data || (emailInput.value || '').trim().toLowerCase() !== v) { return; }
                    markEmailTaken(!!(data.valid && data.taken));
                })
                .catch(function () {});
        };

        if (emailInput.getAttribute('data-taken-email') === '1') {
            markEmailTaken(true);
        }
        emailInput.addEventListener('input', function () {
            clearTimeout(eTimer);
            eTimer = setTimeout(checkEmail, 300);
        });
        emailInput.addEventListener('blur', function () {
            clearTimeout(eTimer);
            checkEmail();
        });
    }

    // ---------------------------------------------------------------
    // Barra de password segura (igual ao painel)
    // ---------------------------------------------------------------
    var passInput = document.getElementById('reg-pass');
    var bar = document.getElementById('regPasswordStrength');
    if (passInput && bar && bar.querySelector) {
        var fill = bar.querySelector('.pw-strength-fill');
        var label = document.getElementById('regPasswordStrengthLabel');
        if (fill && label) {
            var update = function () {
                var v = passInput.value || '';
                bar.classList.remove('is-weak', 'is-medium', 'is-strong');
                if (!v) {
                    fill.style.width = '0%';
                    label.textContent = '';
                    return;
                }
                var score = 0;
                if (v.length >= 6) score++;
                if (v.length >= 10) score++;
                if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
                if (/[0-9]/.test(v)) score++;
                if (/[^A-Za-z0-9]/.test(v)) score++;
                var state = score <= 1 ? 'weak' : (score <= 3 ? 'medium' : 'strong');
                var widths = { weak: '33%', medium: '66%', strong: '100%' };
                fill.style.width = widths[state];
                label.textContent = bar.getAttribute('data-' + state) || '';
                bar.classList.add('is-' + state);
            };
            passInput.addEventListener('input', update);
            update();
        }
    }
})();
