<?php
declare(strict_types=1);

/** Δημιουργεί τη σύνδεση PDO προς τη βάση της βιβλιοθήκης. */
final class Database
{
    /** Χρησιμοποιεί UTF-8, εξαιρέσεις και προετοιμασμένα ερωτήματα του διακομιστή. */
    public static function connect(): PDO
    {
        $config = database_config();
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['host'], $config['port'], $config['name']);
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
