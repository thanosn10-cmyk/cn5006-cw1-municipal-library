<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

Auth::openSession();
if (Auth::signedIn()) {
    redirect_to('dashboard.php');
}
$errors = [];
$notice = '';
$registered = !empty($_SESSION['registered']);
unset($_SESSION['registered']);
$email = strtolower(trim(post_text('email')));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_text('password');
    if (!valid_csrf()) {
        http_response_code(403);
        $notice = 'Η φόρμα έληξε. Συμπλήρωσε ξανά τον κωδικό πρόσβασης.';
    } else {
        $errors = Validator::loginErrors($email, $password);
        if (!$errors) {
            try {
                $user = (new UserRepository(Database::connect()))->authenticate($email, $password);
                if ($user !== null) {
                    Auth::signIn($user);
                    redirect_to('dashboard.php');
                }
                $notice = 'Το email ή ο κωδικός πρόσβασης είναι λανθασμένος.';
            } catch (PDOException $exception) {
                http_response_code(503);
                $notice = 'Η βάση της βιβλιοθήκης δεν είναι διαθέσιμη. Δοκίμασε ξανά σε λίγο.';
            }
        }
    }
}
page_header('Σύνδεση', 'login');
?>
<main id="main-content" class="auth-section">
    <div class="auth-layout">
        <div class="auth-intro">
            <p class="eyebrow">Λογαριασμός βιβλιοθήκης</p>
            <h1>Σύνδεση</h1>
            <p>Συνδέσου με το email και τον κωδικό σου για να μπεις στον προσωπικό σου χώρο.</p>
        </div>
        <div class="form-card">
            <?php if ($registered): ?><p class="notice success" role="status">Ο λογαριασμός σου δημιουργήθηκε. Μπορείς τώρα να συνδεθείς.</p><?php endif; ?>
            <?php if ($notice !== ''): ?><p class="notice" role="alert"><?= h($notice) ?></p><?php endif; ?>
            <form method="post" action="login.php" data-validate="login">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="username" required maxlength="254"
                        value="<?= h($email) ?>" <?= field_status($errors, 'email') ?>>
                    <?php field_error($errors, 'email'); ?>
                </div>
                <div class="field">
                    <label for="password">Κωδικός πρόσβασης</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        required <?= field_status($errors, 'password') ?>>
                    <?php field_error($errors, 'password'); ?>
                </div>
                <button type="submit" class="button">Σύνδεση</button>
            </form>
            <p class="form-switch">Πρώτη επίσκεψη; <a class="text-link" href="register.php">Δημιουργία λογαριασμού</a></p>
        </div>
    </div>
</main>
<script src="js/validation.js" defer></script>
<?php page_footer(); ?>
