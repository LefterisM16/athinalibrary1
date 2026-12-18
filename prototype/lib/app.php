<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function field(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function go(string $url): void { header('Location: '.$url); exit; }
function requireLogin(): void { if (!isset($_SESSION['user_id'])) go('login.php'); }
function validToken(): bool { return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], field('csrf')); }
function csrfField(): void { $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function notice(string $message, bool $error=true): void { if ($message !== '') echo '<p role="status" class="'.($error?'error':'success').'">'.h($message).'</p>'; }
function sections(): array { return ['catalog'=>['Κατάλογος βιβλίων',['member','librarian']], 'my-reservations'=>['Οι κρατήσεις μου',['member']], 'my-loans'=>['Οι δανεισμοί μου',['member']], 'books'=>['Διαχείριση βιβλίων',['librarian']], 'reservations'=>['Διαχείριση κρατήσεων',['librarian']], 'loans'=>['Διαχείριση δανεισμών',['librarian']]]; }
/** Render common header and navigation. */
function pageStart(string $title, bool $map=false): void {
 echo '<!doctype html><html lang="el"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.h($title).' | Δημοτική Βιβλιοθήκη</title><link rel="stylesheet" href="css/style.css">';
 if ($map) echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>';
 echo '<script defer src="js/app.js"></script></head><body><header><nav class="wrap top"><a href="index.php">Δημοτική Βιβλιοθήκη Αθηνών</a><div>';
 if (isset($_SESSION['user_id'])) { echo '<a href="dashboard.php">Πίνακας ελέγχου</a><form method="post" action="logout.php">'; csrfField(); echo '<button>Αποσύνδεση</button></form>'; } else echo '<a href="login.php">Σύνδεση</a><a href="register.php">Εγγραφή</a>';
 echo '</div></nav></header>';
}
function pageEnd(): void
{
    echo '<footer class="site-footer">
        <p>Δομοκού 2, Αθήνα 104 40</p>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη Αθηνών</p>
    </footer>
    </body>
    </html>';
}
