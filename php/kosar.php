<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: bejelentkezes.php");
    exit;
}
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
            <a href="chat.php">Chat</a>
        </li>
    </ul>
</nav>
<div>
    <p class="kosar">Kosarad</p>
    <div class="kosar-termek">
        <button class="torles-gomb">&#x2716;</button>
        <img src="../image/YeezyFoamRnnrSand.jpg" alt="Yeezy Foam Rnnr Sand">
        <div class="termek-adatok">
            <div>
                <p class="termek-nev">Yeezy Foam Rnnr Sand</p>
                <p>Méret: 42</p>
            </div>
            <div>
                <p>123.980 Ft</p>
                <p>Mennyiség: 1 db</p>
            </div>
        </div>
    </div>
    <div class="kosar-termek">
        <button class="torles-gomb">&#x2716;</button>
        <img src="../image/AirJordan1MidLightSmokeGrey.jpg" alt="Air Jordan 1 Mid Light Smoke Grey">
        <div class="termek-adatok">
            <div>
                <p class="termek-nev">Air Jordan 1 Mid Light Smoke Grey</p>
                <p>Méret: 42</p>
            </div>
            <div>
                <p>98.990 Ft</p>
                <p>Mennyiség: 1 db</p>
            </div>
        </div>
    </div>
    <div class="vegosszeg">
        <p>Végösszeg: <span id="vegosszeg-ertek">222.970 Ft</span></p>
    </div>
    <button class="vasarlas-gomb">Vásárlás</button>
</div>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
</body>
</html>
