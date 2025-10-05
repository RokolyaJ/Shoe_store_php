<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>FootSneakers</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<header id="teteje">
    <div class="top-header">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="profil.php">Profil</a>
            <a href="kosar.php">Kosár</a>
        <?php else: ?>
            <img src='../image/bejelenkezesikon.png' alt="bejelenkezesikon.png" width="30" height="30">
            <a href="bejelentkezes.php">Bejelentkezés</a>
            <img src='../image/regisztracioikon.jpg' alt="regisztracioikon.jpg" width="30" height="30">
            <a href="regiszter.php">Regisztráció</a>
        <?php endif; ?>
    </div>
    <h1 class="center">SneakersFoot</h1>
</header>
<nav>
    <ul>
        <li>
            <a href="../index.php">Főoldal</a>
        </li>
        <li>
            <a href="kinalat.php">Cipő kínálat</a>
        </li>
        <li>
            <a href="informacio.php">Információ</a>
        </li>
        <li>
            <a href="chat.html">Chat</a>
        </li>
    </ul>
</nav>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
<div class="box">
<section id="gyik">
    <h2>Gyakran Ismételt Kérdések(GYIK)</h2>
    <div class = "questionHeader">
        <div>
            <div class="question">
                <h3>Az oldalon lehet történelmi cipőket venni?</h3>
                <p>
                    Lehet, de sok idő mire beszerezzük.
                </p>
            </div>

            <div class="question">
                <h3>Ha nem megfelelő a cipő méret vagy szín akkor vissza lehet küldeni és ki lehet cserélni?</h3>
                <p>
                    Természetesen, 30 napos visszaküldést garantálunk.
                </p>
            </div>
            <div class="question">
                <h3>Fel lehet próbálni személyesen a cipőket a boltba?</h3>
                <p>
                    Igen, meg lehet tekinteni és fel is lehet próbálni.
                </p>
            </div>
            <div class="question">
                <h3>A cipők eredetiek?</h3>
                <p>
                    Minden termékünk eredeti, figyelünk a minőségre és a kényelemre.
                </p>
            </div>
            <div class="question">
                <h3>Külföldre is lehet rendelni?</h3>
                <p>
                    Igen, külföldről is lehet rendelni az oldalunkról.
                </p>
            </div>
        </div>
    </div>
    <h2>Ha kérdésed van, itt felteheted nekünk: </h2>
    <section id="chat-window" class="center">
        <form id="chat-form" method="post">
            <h3>Üzenet</h3>
            <input type="text" id="message" name="message" placeholder="Üzenet" required>
            <input type="submit" name="message-send" value="Küldés">
        </form>
        </section>
</section>
</div>
