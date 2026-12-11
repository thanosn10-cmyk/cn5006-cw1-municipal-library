<?php
declare(strict_types=1);

/** Αντιστοιχίζει κάθε επιλογή μενού στον ρόλο, στο κείμενο, στο εικονίδιο και στη σελίδα της. */
function library_sections(): array
{
    return [
        'catalogue' => [MEMBER, 'Κατάλογος βιβλίων', 'Αναζήτηση τίτλων και διαθεσιμότητα αντιτύπων.', 'book', 'member-catalogue.php'],
        'reservations' => [MEMBER, 'Οι κρατήσεις μου', 'Προβολή και ακύρωση προσωπικών κρατήσεων.', 'bookmark', 'member-reservations.php'],
        'loans' => [MEMBER, 'Οι δανεισμοί μου', 'Αντίτυπα που έχεις δανειστεί και προθεσμίες επιστροφής.', 'calendar', 'member-loans.php'],
        'history' => [MEMBER, 'Ιστορικό δανεισμών', 'Τα βιβλία που έχεις επιστρέψει στη βιβλιοθήκη.', 'clock', 'member-loans.php?view=history'],
        'manage-books' => [LIBRARIAN, 'Διαχείριση βιβλίων', 'Προσθήκη και επεξεργασία αντιτύπων στον κατάλογο.', 'book', 'librarian-books.php'],
        'member-reservations' => [LIBRARIAN, 'Κρατήσεις μελών', 'Οι κρατήσεις των μελών ανά αντίτυπο.', 'bookmark', 'librarian-reservations.php'],
        'issue-loans' => [LIBRARIAN, 'Καταχώριση δανεισμού', 'Παράδοση κρατημένου αντιτύπου σε μέλος.', 'calendar', 'librarian-loans.php'],
        'returns' => [LIBRARIAN, 'Επιστροφές βιβλίων', 'Παραλαβή αντιτύπων και ολοκλήρωση δανεισμών.', 'return', 'librarian-loans.php?view=returns'],
    ];
}

/** Σχεδιάζει το εικονίδιο της ενότητας. Το κείμενο του συνδέσμου δίνει το προσβάσιμο όνομα. */
function section_icon(string $name): string
{
    $paths = [
        'book' => '<path d="M12 6c-3-2-6-2-9-1v14c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1Zm0 0v14"/>',
        'bookmark' => '<path d="M6 3h12v18l-6-4-6 4V3Z"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'return' => '<path d="m8 4-5 5 5 5M3 9h11a6 6 0 0 1 0 12"/>',
    ];
    return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        . ' stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $paths[$name] . '</svg>';
}

/** Εμφανίζει το προσωρινό περιεχόμενο μιας προστατευμένης ενότητας. */
function show_section(string $slug): void
{
    Auth::requireLogin();
    $sections = library_sections();
    $section = $sections[$slug] ?? null;
    if ($section === null) {
        http_response_code(404);
        $title = 'Η σελίδα δεν βρέθηκε';
        $message = 'Έλεγξε τη διεύθυνση ή επίλεξε μια ενότητα από το μενού σου.';
    } elseif (!Auth::hasRole($section[0])) {
        http_response_code(403);
        $title = 'Forbidden Action';
        $message = 'Ο λογαριασμός σου δεν έχει πρόσβαση σε αυτή την ενότητα.';
    } else {
        $title = $section[1];
        $message = 'Η λειτουργία αυτή θα είναι διαθέσιμη στη δεύτερη έκδοση της εφαρμογής.';
    }
    page_header($title, 'dashboard');
?>
<main id="main-content" class="dashboard-section">
    <div class="dashboard-head">
        <p class="eyebrow"><?= h(role_label($_SESSION['role_id'])) ?></p>
        <h1><?= h($title) ?></h1>
        <p><?= h($message) ?></p>
        <a class="text-link" href="dashboard.php">← Επιστροφή στον χώρο μου</a>
    </div>
</main>
<?php
    page_footer();
}
