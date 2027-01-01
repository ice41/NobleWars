(function () {
    'use strict';

    var toggles = document.querySelectorAll('[data-password-toggle]');
    Array.prototype.forEach.call(toggles, function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-password-toggle'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? btn.getAttribute('data-hide') : btn.getAttribute('data-show');
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });

    var input = document.getElementById('new_password');
    var bar = document.getElementById('passwordStrength');
    if (!input || !bar || !bar.querySelector) return;
    var fill = bar.querySelector('.pw-strength-fill');
    var label = document.getElementById('passwordStrengthLabel');
    if (!fill || !label) return;

    function update() {
        var v = input.value || '';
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
    }

    input.addEventListener('input', update);
    update();
})();
