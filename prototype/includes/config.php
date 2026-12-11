<?php
declare(strict_types=1);

const MEMBER = 1;
const LIBRARIAN = 2;
const REGISTRATION_CODES = [MEMBER => 'MEMB2026', LIBRARIAN => 'LIBR2026'];
// Θέση της εισόδου σε μέτρα από τη νοτιοδυτική γωνία του χάρτη.
const LIBRARY_POSITION = ['x' => 440, 'y' => 310];

/** Διαβάζει τις ρυθμίσεις σύνδεσης ή χρησιμοποιεί τις τοπικές προεπιλογές του XAMPP. */
function database_config(): array
{
    $password = getenv('DB_PASSWORD');
    return [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'library_cn5006',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => $password === false ? '' : $password,
    ];
}
