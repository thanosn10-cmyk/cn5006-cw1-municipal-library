<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

Auth::openSession();
if (Auth::signedIn()) {
    redirect_to('dashboard.php');
}
$errors = [];
$notice = '';
$username = trim(post_text('username'));
$email = strtolower(trim(post_text('email')));
$role = post_text('role_id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_text('password');
    if (!valid_csrf()) {
        http_response_code(403);
        $notice = 'Η φόρμα έληξε. Συμπλήρωσε ξανά τον κωδικό πρόσβασης και τον κωδικό εγγραφής.';
    } else {
        $errors = Validator::registrationErrors($username, $email, $password, $role, trim(post_text('registration_code')));
        if (!$errors) {
            try {
                (new UserRepository(Database::connect()))->register($username, $email, $password, (int) $role);
                $_SESSION['registered'] = true;
                redirect_to('login.php');
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) {
                    $notice = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
                } else {
                    http_response_code(503);
                    $notice = 'Η βάση της βιβλιοθήκης δεν είναι διαθέσιμη. Δοκίμασε ξανά σε λίγο.';
                }
            }
        }
    }
}
page_header('Εγγραφή', 'register');
?>
<main id="main-content" class="auth-section">
    <div class="auth-layout">
        <div class="auth-intro">
            <p class="eyebrow">Λογαριασμός βιβλιοθήκης</p>
            <h1>Εγγραφή</h1>
            <p>Για να ανοίξεις λογαριασμό, θα χρειαστείς τον κωδικό εγγραφής που σου έδωσε η βιβλιοθήκη.</p>
        </div>
        <div class="form-card">
            <?php if ($notice !== ''): ?><p class="notice" role="alert"><?= h($notice) ?></p><?php endif; ?>
            <form method="post" action="register.php" data-validate="register">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="field">
                    <label for="username">Όνομα χρήστη</label>
                    <input id="username" name="username" autocomplete="username" required minlength="3" maxlength="32"
                        value="<?= h($username) ?>" <?= field_status($errors, 'username', true) ?>>
                    <small id="username-hint" class="field-hint">3–32 χαρακτήρες, χωρίς κενά.</small>
                    <?php field_error($errors, 'username'); ?>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" required maxlength="254"
                        value="<?= h($email) ?>" <?= field_status($errors, 'email') ?>>
                    <?php field_error($errors, 'email'); ?>
                </div>
                <div class="field">
                    <label for="password">Κωδικός πρόσβασης</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" minlength="8"
                        required <?= field_status($errors, 'password', true) ?>>
                    <small id="password-hint" class="field-hint">Τουλάχιστον 8 χαρακτήρες και έως 72 bytes. Τα ελληνικά γράμματα καταλαμβάνουν περισσότερα από ένα byte.</small>
                    <?php field_error($errors, 'password'); ?>
                </div>
                <div class="field">
                    <label for="role_id">Ρόλος</label>
                    <select id="role_id" name="role_id" required <?= field_status($errors, 'role_id') ?>>
                        <option value="">Επίλεξε ρόλο</option>
                        <option value="1" <?= $role === '1' ? 'selected' : '' ?>>Μέλος</option>
                        <option value="2" <?= $role === '2' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                    </select>
                    <?php field_error($errors, 'role_id'); ?>
                </div>
                <div class="field">
                    <label for="registration_code">Κωδικός εγγραφής</label>
                    <input id="registration_code" name="registration_code" type="password" autocomplete="off"
                        required maxlength="8" <?= field_status($errors, 'registration_code') ?>>
                    <?php field_error($errors, 'registration_code'); ?>
                </div>
                <button type="submit" class="button">Δημιουργία λογαριασμού</button>
            </form>
            <p class="form-switch">Έχεις ήδη λογαριασμό; <a class="text-link" href="login.php">Σύνδεση</a></p>
        </div>
    </div>
</main>
<script src="js/validation.js" defer></script>
<?php page_footer(); ?>
