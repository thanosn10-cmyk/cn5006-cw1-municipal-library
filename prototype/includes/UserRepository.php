<?php
declare(strict_types=1);

/** Συγκεντρώνει τα δύο ερωτήματα του συστήματος χρηστών. */
final class UserRepository
{
    private PDO $db;

    /** Χρησιμοποιεί τη σύνδεση της τρέχουσας αίτησης. */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Καταχωρίζει χρήστη με hash και αφήνει τα UNIQUE κλειδιά να ελέγξουν διπλοεγγραφές. */
    public function register(string $username, string $email, string $password, int $role): void
    {
        $query = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        $query->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    }

    /** Επιστρέφει τα στοιχεία του λογαριασμού μόνο αν επαληθευτεί το συνθηματικό. */
    public function authenticate(string $email, string $password): ?array
    {
        $query = $this->db->prepare('SELECT id, username, password_hash, role_id FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'role_id' => (int) $user['role_id'],
        ];
    }
}
