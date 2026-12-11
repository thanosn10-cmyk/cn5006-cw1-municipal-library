<?php
declare(strict_types=1);

/** Διαφεύγει ειδικούς χαρακτήρες πριν εμφανιστεί μια τιμή σε HTML. */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Ανακτά αποκλειστικά απλή τιμή κειμένου από τη φόρμα. */
function post_text(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

/** Στέλνει τον browser σε γνωστή τοπική σελίδα μετά την επεξεργασία φόρμας. */
function redirect_to(string $page): void
{
    header('Location: ' . $page, true, 303);
    exit;
}

/** Επιστρέφει το ελληνικό όνομα του επιβεβαιωμένου ρόλου. */
function role_label(int $role): string
{
    return $role === LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}

/** Δημιουργεί ένα τυχαίο διακριτικό για τις φόρμες του τρέχοντος session. */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Επιβεβαιώνει ότι η υποβληθείσα φόρμα περιέχει το διακριτικό του session. */
function valid_csrf(): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], post_text('csrf_token'));
}

/** Παράγει τα γνωρίσματα προσβασιμότητας ενός πεδίου μαζί με τη σύνδεση στο μήνυμά του. */
function field_status(array $errors, string $name, bool $hasHint = false): string
{
    $description = ($hasHint ? $name . '-hint ' : '') . $name . '-error';
    return 'aria-describedby="' . h($description) . '" aria-invalid="'
        . (isset($errors[$name]) ? 'true' : 'false') . '"';
}

/** Κρατά σταθερή θέση μηνύματος για τους ελέγχους PHP και JavaScript. */
function field_error(array $errors, string $name): void
{
    echo '<span class="field-error" id="' . h($name) . '-error" data-error-for="' . h($name) . '">'
        . h($errors[$name] ?? '') . '</span>';
}
