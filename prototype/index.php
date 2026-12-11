<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
page_header('Αρχική', 'home');
?>
<main id="main-content">
    <section class="home-hero wrap" aria-labelledby="home-title">
        <div class="hero-intro">
            <h1 id="home-title">Δημοτική<br><span>Βιβλιοθήκη</span></h1>
            <p class="hero-lead">Έλα να διαβάσεις στο αναγνωστήριο ή γίνε μέλος για να παίρνεις μαζί σου βιβλία από τη συλλογή μας.</p>
            <div class="hero-actions">
                <?php if (Auth::signedIn()): ?>
                    <a class="button" href="dashboard.php">Ο λογαριασμός μου</a>
                <?php else: ?>
                    <a class="button" href="register.php">Δημιουργία λογαριασμού</a>
                <?php endif; ?>
                <a class="text-link" href="#visit">Ώρες και πρόσβαση</a>
            </div>
        </div>
        <figure class="hero-picture">
            <img src="pictures/exterior.jpg" width="1200" height="800" alt="Πρόσοψη βιβλιοθήκης από τούβλο και γυαλί ανάμεσα σε δέντρα.">
            <figcaption>Εξωτερική όψη · Ενδεικτική φωτογραφία</figcaption>
        </figure>
    </section>

    <div class="info-strip">
        <dl class="wrap info-grid">
            <div><dt>Καθημερινές</dt><dd>09:00–18:00</dd></div>
            <div><dt>Αναγνωστήριο</dt><dd>Ελεύθερη είσοδος</dd></div>
            <div><dt>Δανεισμός</dt><dd>Με εγγραφή μέλους</dd></div>
        </dl>
    </div>

    <section class="library-section wrap" id="library" aria-labelledby="library-title">
        <figure class="collection-photo">
            <img loading="lazy" src="pictures/interior.jpg" width="1200" height="800" alt="Ξύλινα ράφια με βιβλία και μεγάλο παράθυρο προς τον κήπο.">
            <figcaption>Εσωτερικός χώρος · Ενδεικτική φωτογραφία</figcaption>
        </figure>
        <div class="library-copy">
            <h2 id="library-title">Στα ράφια και<br>στο αναγνωστήριο</h2>
            <p>Η συλλογή περιλαμβάνει ελληνική και ξένη λογοτεχνία, ιστορικά βιβλία και παιδικά αναγνώσματα. Αν ψάχνεις το επόμενο βιβλίο σου, ο βιβλιοθηκονόμος μπορεί να σε βοηθήσει να διαλέξεις.</p>
            <p>Για να διαβάσεις εδώ, αρκεί να περάσεις στις ώρες λειτουργίας. Για τον πρώτο σου δανεισμό, ζήτησε από το γραφείο τον κωδικό εγγραφής μέλους.</p>
        </div>
    </section>

    <section class="visit-section" id="visit" aria-labelledby="visit-title">
        <div class="wrap visit-layout">
            <div class="visit-copy">
                <h2 id="visit-title">Η επίσκεψή σου</h2>
                <p>Η είσοδος της βιβλιοθήκης βλέπει στην Πλατεία της Ελιάς, απέναντι από το Άλσος των Πεύκων. Επίλεξε τον δείκτη για να δεις την τοπική της θέση.</p>
                <dl class="hours">
                    <div><dt>Δευτέρα–Παρασκευή</dt><dd>09:00–18:00</dd></div>
                    <div><dt>Σάββατο</dt><dd>10:00–14:00</dd></div>
                    <div><dt>Κυριακή</dt><dd>Κλειστά</dd></div>
                </dl>
            </div>
            <div class="map-panel">
                <div id="library-map" role="region" aria-label="Χάρτης υποθετικής γειτονιάς με δείκτη στη βιβλιοθήκη"
                     data-x="<?= LIBRARY_POSITION['x'] ?>" data-y="<?= LIBRARY_POSITION['y'] ?>">
                    <noscript>
                        <svg viewBox="0 0 900 520" preserveAspectRatio="xMidYMid slice" role="img" aria-labelledby="static-map-title">
                            <title id="static-map-title">Η βιβλιοθήκη δίπλα στην Πλατεία της Ελιάς, ανατολικά από το Άλσος των Πεύκων.</title>
                            <image href="pictures/neighbourhood.svg" width="900" height="520"/>
                            <use href="pictures/neighbourhood.svg#library-pin"
                                 x="<?= LIBRARY_POSITION['x'] ?>" y="<?= 520 - LIBRARY_POSITION['y'] ?>"/>
                        </svg>
                    </noscript>
                </div>
                <p class="map-caption" id="map-coordinates">Τοπική θέση · Χ <?= LIBRARY_POSITION['x'] ?> μ., Υ <?= LIBRARY_POSITION['y'] ?> μ.</p>
            </div>
        </div>
    </section>
</main>
<script src="assets/vendor/leaflet/leaflet.js" defer></script>
<script src="js/map.js" defer></script>
<?php page_footer(); ?>
