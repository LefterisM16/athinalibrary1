<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/app.php';
require_once __DIR__ . '/lib/UserAccounts.php';
if (isset($_SESSION['user_id'])) {
    go('dashboard.php');
}
$username = trim(field('username'));
$email = trim(field('email'));
$role = field('role');
$password = field('password');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codes = ['member' => 'MEMB2026', 'librarian' => 'LIBR2026'];
    if (!validToken()) {
        $error = 'Η φόρμα έληξε. Δοκιμάστε ξανά.';
    } elseif (!preg_match('/^.{1,50}$/usD', $username)) {
        $error = 'Συμπληρώστε όνομα χρήστη έως 50 χαρακτήρες.';
    } elseif (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Συμπληρώστε έγκυρο email.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error = 'Ο κωδικός πρέπει να έχει μήκος 8–72 byte.';
    } elseif (!isset($codes[$role]) || !hash_equals($codes[$role], field('registration_code'))) {
        $error = 'Ο ειδικός κωδικός δεν αντιστοιχεί στον επιλεγμένο ρόλο.';
    } else {
        try {
            $accounts = new UserAccounts(database());
            if ($accounts->register($username, $email, $password, $role)) {
                $_SESSION['registered'] = true;
                go('login.php');
            }
            $error = 'Ο ρόλος δεν έχει ρυθμιστεί στη βάση.';
        } catch (PDOException $e) {
            $error = (int)($e->errorInfo[1] ?? 0) === 1062
                ? 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.'
                : 'Η εγγραφή δεν ολοκληρώθηκε. Ελέγξτε τη σύνδεση με τη βάση.';
        }
    }
}
pageStart('Εγγραφή');
?>
<main id="main" class="wrap account"><aside><a class="back" href="index.php">← Αρχική</a>
<h1>Εγγραφή</h1><p>Δημιουργήστε λογαριασμό με τον ειδικό κωδικό που σας έδωσε η διεύθυνση της βιβλιοθήκης.</p></aside>
<form method="post" class="panel" data-validation="register">
<?php csrfField(); notice($error); ?>
<label for="username">Όνομα χρήστη</label><input id="username" name="username" autocomplete="username" required maxlength="50" value="<?= h($username) ?>">
<label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="255" value="<?= h($email) ?>">
<label for="password">Κωδικός πρόσβασης</label><input id="password" name="password" type="password" autocomplete="new-password" aria-describedby="hint" required>
<small id="hint">8–72 byte. Ένα ελληνικό γράμμα συνήθως καταλαμβάνει 2 byte.</small>
<label for="role">Ρόλος</label><select name="role" id="role" required><option value="">Επιλέξτε ρόλο</option>
<option value="member" <?= $role === 'member' ? 'selected' : '' ?>>Μέλος</option>
<option value="librarian" <?= $role === 'librarian' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option></select>
<label for="registration_code">Ειδικός κωδικός εγγραφής</label><input id="registration_code" name="registration_code" type="password" autocomplete="off" required>
<button class="button">Δημιουργία λογαριασμού</button><a href="login.php">Έχω ήδη λογαριασμό</a>
</form></main><?php pageEnd(); ?>
