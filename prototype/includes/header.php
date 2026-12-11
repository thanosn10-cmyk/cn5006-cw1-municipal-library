<?php
declare(strict_types=1);

/** Εμφανίζει την κεφαλίδα και την κοινή πλοήγηση ανάλογα με το session. */
function page_header(string $title, string $active = ''): void
{
    $current = static function (string $link) use ($active): string {
        return $active === $link ? ' aria-current="page"' : '';
    };
    ?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4b1836">
    <title><?= h($title) ?> | Δημοτική Βιβλιοθήκη</title>
    <?php if ($active === 'home'): ?>
        <link rel="stylesheet" href="assets/vendor/leaflet/leaflet.css">
        <script src="js/nav.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main-content">Μετάβαση στο περιεχόμενο</a>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="index.php" aria-label="Δημοτική Βιβλιοθήκη, αρχική σελίδα">
            <span class="book-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="brand-type">Δημοτική<br>Βιβλιοθήκη</span>
        </a>
        <nav aria-label="Πλοήγηση βιβλιοθήκης" class="site-nav library-nav">
            <a href="index.php#library">Η βιβλιοθήκη</a>
            <a href="index.php#visit">Επίσκεψη</a>
        </nav>
        <nav aria-label="Λογαριασμός" class="site-nav account-nav">
            <?php if (Auth::signedIn()): ?>
                <a class="nav-account" href="dashboard.php"<?= $current('dashboard') ?>>Ο χώρος μου</a>
                <form action="logout.php" method="post" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <button class="nav-button" type="submit">Αποσύνδεση</button>
                </form>
            <?php else: ?>
                <a class="nav-account" href="login.php"<?= $current('login') ?>>Σύνδεση</a>
                <a class="nav-button" href="register.php"<?= $current('register') ?>>Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php
}
