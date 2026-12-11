<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
Auth::requireLogin();
$role = $_SESSION['role_id'];
page_header('Ο χώρος μου', 'dashboard');
?>
<main id="main-content" class="dashboard-section">
    <div class="dashboard-head">
        <p class="eyebrow"><?= h(role_label($role)) ?></p>
        <h1>Ο χώρος μου</h1>
        <p>Καλώς ήρθες, <strong><?= h($_SESSION['username']) ?></strong>.</p>
    </div>
    <nav class="card-grid" aria-label="Λειτουργίες λογαριασμού">
        <?php foreach (library_sections() as [$allowedRole, $title, $description, $icon, $url]): ?>
            <?php if ($role !== $allowedRole) { continue; } ?>
            <a class="action-card" href="<?= h($url) ?>">
                <span class="card-icon"><?= section_icon($icon) ?></span>
                <div class="card-copy"><h2><?= h($title) ?></h2><p><?= h($description) ?></p></div>
                <span class="card-arrow" aria-hidden="true">→</span>
            </a>
        <?php endforeach; ?>
    </nav>
</main>
<?php page_footer(); ?>
