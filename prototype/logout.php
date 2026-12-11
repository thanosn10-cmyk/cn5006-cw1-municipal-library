<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !valid_csrf()) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
    } else {
        http_response_code(403);
    }
    page_header('Αποσύνδεση');
    ?>
    <main id="main-content" class="dashboard-section">
        <div class="dashboard-head">
            <h1>Η αποσύνδεση δεν ολοκληρώθηκε</h1>
            <p>Χρησιμοποίησε το κουμπί αποσύνδεσης από το μενού του λογαριασμού σου.</p>
            <a href="index.php" class="text-link">Επιστροφή στην αρχική</a>
        </div>
    </main>
    <?php
    page_footer();
    exit;
}
Auth::signOut();
redirect_to('index.php');
