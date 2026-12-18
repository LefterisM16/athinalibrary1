<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/app.php';
require_once __DIR__ . '/lib/UserAccounts.php';
if (isset($_SESSION['user_id'])) {
    go('dashboard.php');
}
$email = trim(field('email'));
$password = field('password');
$error = '';
$registered = !empty($_SESSION['registered']);
unset($_SESSION['registered']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validToken()) {
        $error = 'Η φόρμα έληξε. Δοκιμάστε ξανά.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || $password === '') {
        $error = 'Συμπληρώστε έγκυρο email και κωδικό.';
    } else {
        try {
            $accounts = new UserAccounts(database());
            $user = $accounts->authenticate($email, $password);
            if ($user !== null) {
                session_regenerate_id(true);
                $_SESSION = ['user_id' => (int)$user['user_id'], 'username' => $user['username'],
                    'role_id' => (int)$user['role_id'], 'role' => $user['role_name'],
                    'csrf' => bin2hex(random_bytes(32))];
                go('dashboard.php');
            }
            $error = 'Ελέγξτε το email και τον κωδικό πρόσβασής σας.';
        } catch (PDOException $e) {
            $error = 'Η βάση δεν είναι διαθέσιμη. Δοκιμάστε αργότερα.';
        }
    }
}
pageStart('Σύνδεση');
?>
<main id="main" class="wrap account"><aside><a class="back" href="index.php">← Αρχική</a>
<h1>Σύνδεση</h1><p>Συνδεθείτε με τα στοιχεία σας για να ανοίξετε τον πίνακα ελέγχου σας.</p></aside>
<form method="post" class="panel" data-validation="login">
<?php csrfField(); notice($error); if ($registered) { notice('Ο λογαριασμός δημιουργήθηκε. Μπορείτε να συνδεθείτε.', false); } ?>
<label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="255" value="<?= h($email) ?>">
<label for="password">Κωδικός πρόσβασης</label><input id="password" name="password" type="password" autocomplete="current-password" required>
<button class="button">Σύνδεση</button><a href="register.php">Δημιουργία λογαριασμού</a>
</form></main><?php pageEnd(); ?>
