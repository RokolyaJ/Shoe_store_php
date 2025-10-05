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
            <a href="chat.php">Chat</a>
        </li>
    </ul>
</nav>
    <div class="box">
        <div class="info">
            <table class="nyitvatartas">
            <tr>
                <th colspan="2">Nyitvatartás</th>
            </tr>
            <tr>
                <td>Hétfő</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Kedd</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Szerda</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Csutörtök</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Péntek</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Szombat</td>
                <td>8:00-20:00</td>
            </tr>
            <tr>
                <td>Vasárnap</td>
                <td>8:00-12:00</td>
            </tr>
            </table>
            <div class="contact-info">
            <h2>Kapcsolat</h2>
            <p>Szeged, Francia utca 12, 6722</p>
            <p>Telefonszám: +36 30/123-4567</p>
            <p>Panaszkezelés: +36 20/123-4567 vagy foothelpsneaker@footseanker.hu</p>
            </div>
        </div>
        <hr>

    </div>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
</body>
    </html>