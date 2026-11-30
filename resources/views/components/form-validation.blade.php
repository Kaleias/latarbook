{{--
    Replaces the browser's built-in validation bubbles ("Please fill out this field") with a short
    message under the field, in the app's own style. The browser's checks (required, min, max, type)
    still run; only the way the message is shown changes.
--}}
<style>
    .field-error {
        display: block;
        color: var(--error-color);
        font-size: 0.75rem;
        margin-top: 4px;
        text-align: left;
    }

    .field-invalid {
        border-color: var(--error-color) !important;
    }
</style>

<script>
    (function () {
        /**
         * Friendlier wording for the common checks; anything else falls back to the browser's own message text.
         */
        function messageFor(field) {
            const v = field.validity;
            if (v.valueMissing) {
                return field.type === 'file' ? 'Please choose a file.' : 'This field is required.';
            }
            if (v.typeMismatch && field.type === 'email') {
                return 'Please enter a valid email address.';
            }
            if (v.rangeOverflow) {
                return 'The most allowed is ' + field.max + '.';
            }
            if (v.rangeUnderflow) {
                return 'The least allowed is ' + field.min + '.';
            }
            if (v.tooShort) {
                return 'Please use at least ' + field.minLength + ' characters.';
            }
            return field.validationMessage;
        }

        function clearError(field) {
            field.classList.remove('field-invalid');
            const next = field.nextElementSibling;
            if (next && next.classList.contains('field-error')) {
                next.remove();
            }
        }

        let focusedThisRound = false;

        /*
         * The "invalid" event fires once per bad field when a form is submitted. Cancelling it stops the
         * browser bubble; the message is placed right after the field.
         */
        document.addEventListener('invalid', function (e) {
            const field = e.target;
            e.preventDefault();
            clearError(field);

            const error = document.createElement('span');
            error.className = 'field-error';
            error.setAttribute('role', 'alert');
            error.textContent = messageFor(field);

            const staleServerError = field.nextElementSibling;
            if (staleServerError && staleServerError.matches('p.email, p.invalid')) {
                staleServerError.remove();
            }

            field.classList.add('field-invalid');
            field.insertAdjacentElement('afterend', error);
            if (field.type === 'file') {
                field.addEventListener('change', function () { clearError(field); }, { once: true });
            }

            if (!focusedThisRound && !field.hidden) {
                focusedThisRound = true;
                field.focus();
                setTimeout(function () { focusedThisRound = false; }, 0);
            }
        }, true);

        document.addEventListener('input', function (e) {
            if (e.target.classList && e.target.classList.contains('field-invalid') && e.target.checkValidity()) {
                clearError(e.target);
            }
        }, true);
    })();
</script>
