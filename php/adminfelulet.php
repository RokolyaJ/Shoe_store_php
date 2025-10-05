<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>FootSneakers</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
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
<main id="admin-panel">
    <section>
        <h2>Regisztrált felhasználók: </h2>
        <table id="delete">
            <tr>
                <th>Felhasználónév</th>
                <th>Felhasználók törlése</th>
            </tr>
        </table>
        <h2>Leadott rendelések:</h2>
        <table>
        </table>
    </section>
</main>
