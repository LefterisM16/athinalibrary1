<?php
require_once __DIR__ . '/lib/app.php';
pageStart('Αρχική', true);
?>
<main id="main" class="wrap">
<section class="hero"><div><p class="kicker">Η βιβλιοθήκη της πόλης</p>
<h1>Δημοτική<br>Βιβλιοθήκη<br><em>Αθηνών</em></h1>
<p class="intro">Στη Δημοτική Βιβλιοθήκη Αθηνών μπορείτε να διαβάσετε στον χώρο της βιβλιοθήκης ή να δανειστείτε βιβλία για το σπίτι.</p>
<a class="textlink" href="#visit">Πώς θα μας βρείτε ↓</a></div>
<img class="heroart" src="pictures/fotografia2.jpg"alt="Εικονογράφηση βιβλιοθήκης με ράφια βιβλίων." width="960" height="780"></section>
<section class="visit" id="visit"><div><p class="kicker">Επίσκεψη</p><h2>Πώς θα μας βρείτε</h2>
<p>Δομοκού 2, Αθήνα 104 40<br>Απέναντι από τον Σταθμό Λαρίσης.</p>
<a class="textlink" href="https://www.openstreetmap.org/?mlat=37.994014&amp;mlon=23.721463#map=17/37.994014/23.721463">Άνοιγμα χάρτη ↗</a></div>
<div><div id="map" aria-label="Χάρτης της βιβλιοθήκης στη Δομοκού 2"></div><p id="map-note" hidden>Για τον οδικό χάρτη χρειάζεται σύνδεση στο διαδίκτυο.</p></div></section>
</main><?php pageEnd(); ?>
