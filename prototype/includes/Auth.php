<?php
declare(strict_types=1);

/** Διαχειρίζεται τη συνεδρία και τον έλεγχο πρόσβασης. */
final class Auth
{
    /** Ανοίγει τη συνεδρία πριν οι φόρμες ή οι ιδιωτικές σελίδες διαβάσουν στοιχεία. */
    public static function openSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    /** Ελέγχει αν το session αντιστοιχεί σε έναν από τους δύο ρόλους. */
    public static function signedIn(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])
            && in_array($_SESSION['role_id'], [MEMBER, LIBRARIAN], true);
    }

    /** Προστατεύει κάθε ιδιωτική σελίδα πριν σταλεί περιεχόμενο. */
    public static function requireLogin(): void
    {
        if (!self::signedIn()) {
            redirect_to('login.php');
        }
    }

    /** Περιορίζει την πρόσβαση στη σελίδα στον ρόλο που την εξυπηρετεί. */
    public static function hasRole(int $role): bool
    {
        return self::signedIn() && $_SESSION['role_id'] === $role;
    }

    /** Ξεκινά τη συνεδρία του χρήστη μετά την επιβεβαίωση του συνθηματικού. */
    public static function signIn(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role_id' => $user['role_id'],
        ];
    }

    /** Διαγράφει τα στοιχεία συνεδρίας και το cookie με την ίδια διαδρομή. */
    public static function signOut(): void
    {
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
        session_destroy();
    }
}
