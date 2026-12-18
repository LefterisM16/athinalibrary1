<?php
require_once __DIR__ . '/lib/app.php';
requireLogin();
$page = $_GET['page'] ?? '';
$section = is_string($page) ? (sections()[$page] ?? null) : null;
if ($section === null) {
    http_response_code(404);
    $title = 'Η σελίδα δεν βρέθηκε';
} elseif (!in_array($_SESSION['role'], $section[1], true)) {
    http_response_code(403);
    $title = 'Forbidden Action';
} else {
    $title = $section[0];
}
pageStart($title);
?>
<main id="main" class="wrap dashboard"><a class="back" href="dashboard.php">← Πίνακας ελέγχου</a>
<h1><?= h($title) ?></h1></main><?php pageEnd(); ?>
