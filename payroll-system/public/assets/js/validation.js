/* Client-side validation (a convenience only: the server validates everything again). */
(function () {
    'use strict';

    function message(el) {
        var v = el.validity;
        if (v.customError) { return el.validationMessage; }
        if (v.valueMissing) { return 'This field is required.'; }
        if (v.typeMismatch) { return 'Enter a valid value.'; }
        if (v.patternMismatch) { return el.getAttribute('data-pattern-message') || 'Invalid format.'; }
        if (v.tooShort) { return 'Must be at least ' + el.minLength + ' characters.'; }
        if (v.tooLong) { return 'Must not exceed ' + el.maxLength + ' characters.'; }
        if (v.rangeUnderflow) { return 'Value must be at least ' + el.min + '.'; }
        if (v.rangeOverflow) { return 'Value must not exceed ' + el.max + '.'; }
        if (v.stepMismatch || v.badInput) { return 'Enter a valid number (up to 2 decimals).'; }
        return el.validationMessage;
    }

    function num(form, name) {
        var el = form.elements[name];
        return el && el.value !== '' ? parseFloat(el.value) : 0;
    }

    function extraRules(form) {
        var confirmEl = form.elements.password_confirm;
        if (confirmEl && form.elements.password) {
            confirmEl.setCustomValidity(confirmEl.value !== form.elements.password.value ? 'Passwords do not match.' : '');
        }
        var ded = form.elements.deductions;
        if (ded && form.elements.basic_salary) {
            var gross = Math.round((num(form, 'basic_salary') + num(form, 'allowances')) * 100);
            var d = Math.round(num(form, 'deductions') * 100);
            ded.setCustomValidity(d > gross ? 'Deductions cannot exceed basic salary plus allowances.' : '');
        }
    }

    function show(form, el) {
        var span = form.querySelector('[data-for="' + el.name + '"]');
        if (span) { span.textContent = el.validity.valid ? '' : message(el); }
        el.classList.toggle('invalid', !el.validity.valid);
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.setAttribute('novalidate', '');

        form.addEventListener('submit', function (e) {
            extraRules(form);
            var first = null;
            form.querySelectorAll('input, select, textarea').forEach(function (el) {
                if (!el.name || el.type === 'hidden') { return; }
                show(form, el);
                if (!el.validity.valid && !first) { first = el; }
            });
            if (first) {
                e.preventDefault();
                first.focus();
            }
        });

        form.addEventListener('blur', function (e) {
            if (e.target.name && e.target.type !== 'hidden') {
                extraRules(form);
                show(form, e.target);
            }
        }, true);

        form.addEventListener('input', function (e) {
            if (e.target.name && e.target.classList.contains('invalid')) {
                extraRules(form);
                show(form, e.target);
            }
        });
    });
})();
