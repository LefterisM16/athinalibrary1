<?php
require_once __DIR__ . '/lib/app.php';
requireLogin();
pageStart('Πίνακας ελέγχου');
?>
<main id="main" class="wrap dashboard"><p class="kicker"><?= $_SESSION['role'] === 'member' ? 'Μέλος' : 'Βιβλιοθηκονόμος' ?></p>
<h1>Πίνακας ελέγχου</h1><p class="intro">Καλώς ήρθες, <?= h($_SESSION['username']) ?>.</p>
<nav class="sections" aria-label="Υπηρεσίες λογαριασμού">
<?php foreach (sections() as $key => [$title, $roles]): ?>
<?php if (in_array($_SESSION['role'], $roles, true)): ?>
<a href="section.php?page=<?= h($key) ?>"><?= h($title) ?><span aria-hidden="true">↗</span></a>
<?php endif; endforeach; ?></nav></main><?php pageEnd(); ?>
