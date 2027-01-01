(function () {
    'use strict';

    var forms = document.querySelectorAll('form[method="post"], form[method="POST"]');
    Array.prototype.forEach.call(forms, function (form) {
        form.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;
            var buttons = form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');
            Array.prototype.forEach.call(buttons, function (btn) {
                if (btn.disabled) return;
                var isInput = btn.tagName === 'INPUT';
                if (!btn.hasAttribute('data-original-label')) {
                    btn.setAttribute('data-original-label', isInput ? btn.value : btn.textContent);
                }
                btn.disabled = true;
                btn.classList.add('is-loading');
                btn.setAttribute('aria-busy', 'true');
                var loadingText = btn.getAttribute('data-loading') || '';
                if (isInput) {
                    if (loadingText) btn.value = loadingText;
                } else if (loadingText) {
                    btn.textContent = loadingText;
                }
            });
        });
    });

    // Formulario de alterar e-mail (painel newgen): botao so activo com os dois campos preenchidos
    var emailForm = document.getElementById('email_form');
    if (emailForm) {
        var emailInput = emailForm.querySelector('#new_email');
        var emailPass = emailForm.querySelector('#password');
        var emailBtn = emailForm.querySelector('button[type="submit"]');
        var syncEmailBtn = function () {
            var ok = !!(emailInput && emailPass && emailBtn && emailInput.value.trim() !== '' && emailPass.value.trim() !== '');
            if (emailBtn) { emailBtn.disabled = !ok; }
        };
        if (emailInput && emailPass && emailBtn) {
            emailInput.addEventListener('input', syncEmailBtn);
            emailPass.addEventListener('input', syncEmailBtn);
            emailForm.addEventListener('submit', function (e) {
                if (emailBtn.disabled) { e.preventDefault(); }
            });
            syncEmailBtn();
        }
    }

    window.addEventListener('pageshow', function () {
        var loading = document.querySelectorAll('.is-loading');
        Array.prototype.forEach.call(loading, function (btn) {
            btn.disabled = false;
            btn.classList.remove('is-loading');
            btn.removeAttribute('aria-busy');
            var original = btn.getAttribute('data-original-label');
            if (original !== null) {
                if (btn.tagName === 'INPUT') {
                    btn.value = original;
                } else {
                    btn.textContent = original;
                }
                btn.removeAttribute('data-original-label');
            }
        });
    });
})();
