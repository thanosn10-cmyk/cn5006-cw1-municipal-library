'use strict';

/**
 * Ελέγχει την τιμή του πεδίου. Η PHP ελέγχει αν ο κωδικός εγγραφής αντιστοιχεί στον ρόλο.
 * @param {HTMLInputElement|HTMLSelectElement} field Το πεδίο της φόρμας.
 * @param {boolean} registration Αν πρόκειται για εγγραφή νέου χρήστη.
 * @returns {string} Το μήνυμα σφάλματος ή κενή συμβολοσειρά αν η τιμή είναι έγκυρη.
 */
function validationMessage(field, registration) {
    const value = field.value;
    switch (field.name) {
        case 'username':
            return /^[\p{L}\p{M}\p{N}_.-]{3,32}$/u.test(value.trim())
                ? '' : 'Χρησιμοποίησε 3–32 γράμματα, αριθμούς ή τα σύμβολα _ . -';
        case 'email': {
            const emailPattern = /^[^@\s.]+(?:\.[^@\s.]+)*@(?:[a-z0-9-]+\.)+[a-z][a-z0-9-]*$/i;
            const valid = !field.validity.typeMismatch && emailPattern.test(value)
                && value.indexOf('@') <= 64 && value.length <= 254;
            return valid ? '' : 'Γράψε μια έγκυρη διεύθυνση email.';
        }
        case 'password': {
            const length = new TextEncoder().encode(value).length;
            if (registration) {
                return Array.from(value).length >= 8 && length <= 72 && !value.includes('\0')
                    ? '' : 'Χρειάζονται τουλάχιστον 8 χαρακτήρες και έως 72 bytes.';
            }
            return length > 0 && length <= 72 && !value.includes('\0')
                ? '' : 'Γράψε τον κωδικό πρόσβασης του λογαριασμού σου.';
        }
        case 'role_id':
            return ['1', '2'].includes(value) ? '' : 'Επίλεξε τον ρόλο του λογαριασμού σου.';
        case 'registration_code':
            return /^[A-Z]{4}[0-9]{4}$/.test(value.trim())
                ? '' : 'Ο κωδικός εγγραφής έχει 4 κεφαλαία λατινικά γράμματα και 4 ψηφία.';
        default:
            return '';
    }
}

/**
 * Ενημερώνει το μήνυμα δίπλα στο πεδίο και την ένδειξη aria-invalid.
 * @param {HTMLFormElement} form Η φόρμα που περιέχει το πεδίο.
 * @param {HTMLInputElement|HTMLSelectElement} field Το πεδίο που ελέγχεται.
 * @returns {boolean} Αν η τιμή είναι έγκυρη.
 */
function checkField(form, field) {
    const message = validationMessage(field, form.dataset.validate === 'register');
    form.querySelector('[data-error-for="' + field.name + '"]').textContent = message;
    field.setAttribute('aria-invalid', message ? 'true' : 'false');
    return !message;
}

document.querySelectorAll('form[data-validate]').forEach(form => {
    form.noValidate = true;
    const fields = form.querySelectorAll('input[required], select[required]');
    form.addEventListener('submit', event => {
        let firstInvalid = null;
        fields.forEach(field => {
            const valid = checkField(form, field);
            if (!valid && !firstInvalid) {
                firstInvalid = field;
            }
        });
        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
    fields.forEach(field => {
        field.addEventListener('input', () => {
            if (field.getAttribute('aria-invalid') === 'true') {
                checkField(form, field);
            }
        });
    });
});
