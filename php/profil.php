<?php

session_start();
if (!isset($_SESSION["username"])) {
    header("Location: bejelentkezes.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: bejelentkezes.php");

    exit;
}

require_once 'functions.php';

define("DEFAULT_PROFILE_PICTURE", '../image/profile/profil.png');
$profile_picture = DEFAULT_PROFILE_PICTURE;

$path = '../image/profile/' . $_SESSION["username"];
$allowed_formats = ["png", "jpg", "jpeg"];

foreach ($allowed_formats as $format) {
    if (file_exists($path . "." . $format))
        $profile_picture = $path . "." . $format;
}

$jsonFilePath = 'C:\xampp\htdocs\2.merfoldko6\2.merfoldko\2.merfoldko\txt\users.json';

$errors = [];
$updated = [];

$users = load_data('\..\txt\users.json');
$foundUser = null;

foreach ($users["users"] as &$user) {
    if ($user["username"] === $_SESSION["username"]) {
        $foundUser = &$user;
        break;
    }
}


if (isset($_POST["upload"])) {
    if (!empty($_POST["old-password"]) && !empty($_POST["new-password"])) {
        $oldpassword = $_POST["old-password"];
        $newpassword = $_POST["new-password"];

        if (password_verify($oldpassword, $foundUser["password"])) {
            $foundUser['password'] = password_hash($newpassword, PASSWORD_DEFAULT);
            $updated[] = "password-updated";
            $_SESSION["data"]["password"] = $foundUser['password']; // Update session
        } else {
            $errors[] = "wrong-old-password";
        }
        $jsonData = json_encode($users, JSON_PRETTY_PRINT);
        if (file_put_contents('..\txt\users.json', $jsonData) === false) {
            $errors[] = "data-save-error";
        }
    }
    if (!empty($_POST["username"])) {
        $foundUser['username'] = $_POST['username'];
        $updated[] = "username-updated";
        $_SESSION["data"]["username"] = $_POST['username'];
        $_SESSION["username"]=$_POST['username'];
    }

    if (!empty($_POST["country"])) {
        $foundUser['country'] = $_POST['country'];
        $updated[] = "country-updated";
        $_SESSION["data"]["country"] = $_POST['country'];
    }

    if (!empty($_POST["town"])) {
        $foundUser['town'] = $_POST['town'];
        $updated[] = "town-updated";
        $_SESSION["data"]["town"] = $_POST['town'];
    }

    if (!empty($_POST["address"])) {
        $foundUser["address"] = $_POST["address"];
        $updated[] = "address-updated";
        $_SESSION["data"]["address"] = $_POST["address"];
    }

    if (isset($_POST["number"])) {
        if (preg_match("/^\+[0-9]{11}$/", $_POST["number"])) {
            $foundUser["number"] = $_POST["number"];
            $updated[] = "number-updated";
            $_SESSION["data"]["number"] = $_POST["number"];
        } else {
            $errors[] = "wrong_number";
        }
    }

    $jsonData = json_encode($users, JSON_PRETTY_PRINT);
    if (file_put_contents('..\txt\users.json', $jsonData) === false) {
        $errors[] = "data-save-error";
    }


    if (empty($errors)) {
        header("Location: profil.php");
        exit;
    }
}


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
<main>
    <section>
        <div class="profile-container">
            <h2 class="center">Fiók adatok</h2>
            <img src="<?php echo $profile_picture; ?>" alt="profilkép" class="icon">
            <form method="post" autocomplete="off" enctype="multipart/form-data">
                <fieldset>
                    <label for="username-label">Felhasználónév: </label>
                    <input type="text" name="username" id="username-label" value="<?php echo $_SESSION["username"]; ?>">

                    <label for="fullname-label">Teljes Név: </label>
                    <input type="text" name="full-name" id="fullname-label" disabled value="<?php echo $_SESSION["data"]["full-name"] ?>">

                    <div class="error">
                    </div>

                    <label for="old-password-label">Régi Jelszó: </label>
                    <input type="password" name="old-password" id="old-password-label">
                    <?php
                    if(in_array("password-updated", $updated)){
                        echo "<div></div>";
                        echo "<div class='succes'>";
                        echo "Sikeres jelszó módosítás!";
                        echo "</div>";
                    }
                    if(count($errors)>0){
                        echo "<div></div>";
                        echo "<div class='error'>";
                        if(in_array("wrong-old-password",$errors)) echo "A régi jelszó helytelen!\n";
                        echo "</div>";
                    }
                    ?>
                    <label for="new-password-label">Új Jelszó: </label>
                    <input type="text" name="new-password" id="new-password-label">

                    <div class="error">
                        <?php
                        if(in_array("empty_newpassword",$errors)) echo "A mező kitöltése kötelező!\n";
                        if(in_array("short_password",$errors)) echo "A a jelszó legalább 8 karaktert kell, hogy tartalmazzon!\n";
                        if(in_array("password_characters",$errors)) echo "A jelszónak tartalmaznia kell betűt és számt is!\n";
                        ?>
                    </div>

                    <label for="email-label">Email: </label>
                    <input type="text" name="email" id="email-label" value="<?php echo $_SESSION["data"]["email"]; ?>">

                    <label for="country-label">Ország: </label>
                    <input type="text" name="country" id="country-label" value="<?php echo $_SESSION["data"]["country"]; ?>">

                    <label for="town-label">Város/Település: </label>
                    <input type="text" name="town" id="town-label" value="<?php if(isset($_SESSION["data"]["town"])) echo $_SESSION["data"]["town"]; ?>">

                    <label for="address-label">Utca házszám :</label>
                    <input type="text" name="address" id="address-label" value="<?php if(isset($_SESSION["data"]["address"])) echo $_SESSION["data"]["address"]; ?>">

                    <label for="number-label">Telefonszám : </label>
                    <input type="text" name="number" id="number-label"  value="<?php echo $_SESSION["data"]["number"]; ?>">
                    <?php
                    if(in_array("wrong_number", $errors)){
                        echo "<div></div>";
                        echo "<div class='error'>";
                        echo "Hibás telefonszám!";
                        echo "</div>";
                    }
                    ?>

                    <label for="profile-picture-label">Profilkép:</label>
                    <input type="file" name="profile-picture" id="profile-picture-label">


                    <input type="submit" id="delete" name="delete" value="Fiók Törlés">
                    <input type="submit" name="upload" value="Adatok Modosítása">

                </fieldset>
            </form>
            <form action="profil.php" method="GET">
                <button type="submit" name="logout" value="true">Kijelentkezés</button>
            </form>

        </div>

    </section>

</main>

<div id="kedvenc">
    Kedvencek:
</div>
<div class="termek-kinalat">
    <div class="termek-item">
        <button class="termek-info-gomb">
            <img src="../image/AirJordan4Bred-Reimagined.jpg" alt="Air Jordan 4 Bred Reimagined">
        </button>
        <p class="termek-nev">Air Jordan 4 Bred Reimagined</p>
        <p class="termek-ar">125.990 Ft</p>
        <div class="meret">
            <label>
                <select name="meret" class="meret-opcio">
                    <option value="38">38</option>
                    <option value="39">39</option>
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                    <option value="43">43</option>
                    <option value="44">44</option>
                    <option value="45">45</option>
                    <option value="46">46</option>
                </select>
            </label>
        </div>
        <button class="kedvencek-gomb">&#9734;</button>
        <button class="kosar-gomb"><i class="fas fa-shopping-cart">Kosárba</i></button>
    </div>

    <div class="termek-item">
        <button class="termek-info-gomb">
            <img src="../image/AirJordan1MidLightSmokeGrey.jpg" alt="Air Jordan 1 Mid Light Smoke Grey">
        </button>
        <p class="termek-nev">Air Jordan 1 Mid Light Smoke Grey</p>
        <p class="termek-ar">98.990 Ft</p>
        <div class="meret">
            <label>
                <select name="meret" class="meret-opcio">
                    <option value="38">38</option>
                    <option value="39">39</option>
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                    <option value="43">43</option>
                    <option value="44">44</option>
                    <option value="45">45</option>
                    <option value="46">46</option>
                </select>
            </label>
        </div>
        <button class="kedvencek-gomb">&#9734;</button>
        <button class="kosar-gomb"><i class="fas fa-shopping-cart">Kosárba</i></button>
    </div>

    <div class="termek-item">
        <button class="termek-info-gomb">
            <img src="../image/YeezyBoost700V1WaveRunner.jpg" alt="Yeezy Boost 700 V1 Wave Runner">
        </button>
        <p class="termek-nev">Yeezy Boost 700 V1 Wave Runner</p>
        <p class="termek-ar">179.990 Ft</p>
        <div class="meret">
            <label>
                <select name="meret" class="meret-opcio">
                    <option value="38">38</option>
                    <option value="39">39</option>
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>
                    <option value="43">43</option>
                    <option value="44">44</option>
                    <option value="45">45</option>
                    <option value="46">46</option>
                </select>
            </label>
        </div>
        <button class="kedvencek-gomb">&#9734;</button>
        <button class="kosar-gomb"><i class="fas fa-shopping-cart">Kosárba</i></button>
    </div>
</div>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
</body>
</html>