<?php
declare(strict_types=1);

/** Ελέγχει τα δεδομένα που υποβάλλονται στις δύο φόρμες. */
final class Validator
{
    /** Συνδυάζει τον έλεγχο email της PHP με το μέγιστο μήκος της στήλης. */
    public static function validEmail(string $email): bool
    {
        return strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Ελέγχει τα στοιχεία εγγραφής, ακόμη και αν έχει απενεργοποιηθεί η JavaScript. */
    public static function registrationErrors(string $username, string $email, string $password, string $role, string $code): array
    {
        $errors = [];
        if (!preg_match('/\A[\p{L}\p{M}\p{N}_.-]{3,32}\z/u', $username)) {
            $errors['username'] = 'Χρησιμοποίησε 3–32 γράμματα, αριθμούς ή τα σύμβολα _ . -';
        }
        if (!self::validEmail($email)) {
            $errors['email'] = 'Γράψε μια έγκυρη διεύθυνση email.';
        }
        // Το bcrypt δέχεται έως 72 bytes, λιγότερους χαρακτήρες όταν χρησιμοποιούνται ελληνικά.
        if (!preg_match('/\A[^\x00]{8,}\z/us', $password) || strlen($password) > 72) {
            $errors['password'] = 'Χρειάζονται τουλάχιστον 8 χαρακτήρες και έως 72 bytes.';
        }
        if (!isset(REGISTRATION_CODES[$role])) {
            $errors['role_id'] = 'Επίλεξε τον ρόλο του λογαριασμού σου.';
        } elseif (!hash_equals(REGISTRATION_CODES[$role], $code)) {
            $errors['registration_code'] = 'Ο κωδικός δεν αντιστοιχεί στον επιλεγμένο ρόλο.';
        }
        return $errors;
    }

    /** Ελέγχει τα πεδία της σύνδεσης πριν γίνει αναζήτηση λογαριασμού. */
    public static function loginErrors(string $email, string $password): array
    {
        $errors = [];
        if (!self::validEmail($email)) {
            $errors['email'] = 'Γράψε μια έγκυρη διεύθυνση email.';
        }
        if ($password === '' || strpos($password, "\0") !== false || strlen($password) > 72) {
            $errors['password'] = 'Γράψε τον κωδικό πρόσβασης του λογαριασμού σου.';
        }
        return $errors;
    }
}
