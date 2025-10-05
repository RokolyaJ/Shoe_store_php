<?php
session_start();
if (isset($_SESSION["username"])) {
    header("Location: profil.php");
    exit;
}

require_once 'functions.php';

$users = load_data('/../txt/users.json');

$errors = [];

if(isset($_POST["register"])) {
    if(empty($_POST['country'])){
        $errors[] = "select_error";
        $country = "";
    } else {
        $country = $_POST["country"];
    }

if(isset($_POST["register"])) {
    if (empty($_POST['town'])) {
        $errors[] = "select_error";
        $town = "";
    } else {
        $town = $_POST["town"];
    }
}

    $username = $_POST["username"];
    $fullname = $_POST["full-name"];
    $password1 = $_POST["password1"];
    $password2 = $_POST["password2"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $phone = $_POST["number"];

    if(trim($username) === ""){
        $errors[] = "empty_username";
    }


    if(trim($fullname) === ""){
        $errors[] = "empty_fullname";
    }


    if(trim($password1) ===  ""){
        $errors[] = "empty_password1";
    }


    if(trim($password2) ===  ""){
        $errors[] = "empty_password2";
    }

    if(strlen($username) > 50){
        $errors[] = "long_username";
    }

    if(!isset($country)){
        $errors[] = "empty_country";
    }

    if(!isset($town)){
        $errors[] = "empty_town";
    }


    foreach($users["users"] as $user) {
        if($user["username"] === $username) {
            $errors[] = "exist_username";
            break;
        }
    }

    foreach($users["users"] as $user) {
        if($user["email"] === $email) {
            $errors[] = "exist_email";
            break;
        }
    }

    if($password1 !== "" && strlen($password1) < 8){
        $errors[] = "short_password";
    }

    if ($password1 !== "" && strlen($password1) >= 5 && (!preg_match("/[A-Za-z]/", $password1) || !preg_match("/[0-9]/", $password1))){
        $errors[] = "password_characters";
    }


    if ($password2 !== "" && $password1 !== $password2){
        $errors[] = "match_password";
    }


    if (trim($email) === ""){
        $errors[] = "no_email";
    }

    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "invalid_email";
    }


    if (trim($phone) === ""){
        $errors[] = "empty_phone";
    }


    if (strlen($phone) !== 12 || !preg_match("/[+]/", $phone) || !preg_match("/[0-9]/", $phone)){
        $errors[] = "wrong_number";
    }




    if (count($errors) === 0) {
        $password = password_hash($password1, PASSWORD_DEFAULT);

        $user = [
            "username" => $username,
            "full-name" => $fullname,
            "password" => $password,
            "email" => $email,
            "country" => $country,
            "town" => $town,
            "address" => $address,
            "number" => $phone,
            "basket" => array(),
            "role" => "user",
            "coupon" => 0
        ];

        save_data('\..\txt\users.json', $user);

    }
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
        <img src='../image/bejelenkezesikon.png' alt="bejelenkezesikon.png" width="30" height="30">
        <a href="bejelentkezes.php">Bejelentkezés</a>
        <img src='../image/regisztracioikon.jpg' alt="regisztracioikon.jpg" width="30" height="30">
        <a>Regisztráció</a>
        <?php if (isset($_SESSION['username'])): ?>
        <a href="profil.php">Profil</a>
        <a href="kosar.php">Kosár</a>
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
<main id="register" class="slide-right">

        <?php
        if(count($errors) == 0 && isset($_POST["register"])){

            echo "<a class='message'>Sikeres regisztráció! A folytatáshoz kérlek jelentkezz be! </a>";
        }
        ?>

    <div class="form-container slide-up">
        <h2 class="center">Regisztráció</h2>
        <form method="post" autocomplete="off">
            <fieldset>
                <label for="username-label" class="required">Felhasználónév: </label>
                <input type="text" name="username" id="username-label" required value="<?php if (isset($_POST['username'])) echo $_POST['username']; ?>">
                <div class="error">
                    <?php
                    if(in_array("empty_username",$errors)) echo "A mező kitöltése kötelező!";
                    if(in_array("long_username",$errors)) echo "A felhasználónév túl hosszú!";
                    if(in_array("exist_username",$errors)) echo "A felhasználónév már foglalt!";
                    ?>
                </div>
                <label for="password-label1" class="required">Jelszó: </label>
                <input type="password" name="password1" id="password-label1" required>
                <div class="error">
                    <?php
                    if(in_array("empty_password",$errors)) echo "A mező kitöltése kötelező!";
                    if(in_array("short_password",$errors)) echo "A jelszó legalább 8 karaktert kell, hogy tartalmazzon!";
                    if(in_array("password_characters",$errors)) echo "A jelszónak tartalmaznia kell betűt és számot is!";
                    ?>
                </div>
                <label for="password-label2" class="required">Jelszó ismét: </label>
                <input type="password" name="password2" id="password-label2" required>
                <div class="error">
                    <?php
                    if(in_array("empty_password2",$errors)) echo "A mező kitöltése kötelező!";
                    if(in_array("match_password",$errors)) echo "A két jelszó nem eggyezik!";
                    ?>
                </div>

                <label for="email-label" class="required">Email: </label>
                <input type="email" name="email" id="email-label" placeholder="ferenc@gmail.com" required value="<?php if (isset($_POST["email"])) echo $_POST["email"]; ?>">
                <div class="error">
                    <?php
                    if(in_array("no_email",$errors)) echo "A mező kitöltése kötelező!";
                    if(in_array("invalid_email",$errors)) echo "Az email nem megfelelő!";
                    if(in_array("exist_username",$errors)) echo "Az email címmel már regisztráltak!";
                    ?>
                </div>

                <label for="fullname-label" class="required">Teljes Név: </label>
                <input type="text" name="full-name" id="fullname-label" placeholder="Kis Ferenc" required value="<?php if (isset($_POST["full-name"])) echo $_POST["full-name"]; ?>">
                <div class="error">
                    <?php
                    if(in_array("empty_fullname",$errors)) echo "A mező kitöltése kötelező!";
                    ?>
                </div>
                <label for="Country-label" class="required">Ország: </label>
                <input type="text" name="country" id="Country-label" placeholder="Magyarország" required value="">
                <div class="error">
                    <?php
                    if(in_array("select_error",$errors)) echo "A mező kitöltése kötelező!";
                    ?>
                </div>

                <label for="town-label" class="required">Város/Település: </label>
                <input type="text" name="town" id="town-label" placeholder="Szeged" required value="">
                <div class="error">
                    <?php
                    if(in_array("select_error",$errors)) echo "A mező kitöltése kötelező!";
                    ?>
                </div>
                <label for="address-label" class="required">Utca házszám : </label>
                <input type="text" name="address" id="address-label" placeholder="Kálmán utca 4" required value="<?php if (isset($_POST["address"])) echo $_POST["address"]; ?>">
                <div class="error">
                    <?php
                    if(in_array("empty_address",$errors)) echo "A mező kitöltése kötelező!";
                    ?>
                </div>

                <label for="number-label" class="required">Telefonszám : </label>
                <input type="text" name="number" id="number-label" placeholder="+36201234567" required value="<?php if (isset($_POST["number"])) echo $_POST["number"]; ?>">
                <div class="error">
                    <?php
                    if(in_array("empty_phone",$errors)) echo "A mező kitöltése kötelező!";
                    if(in_array("wrong_number",$errors)) echo "A telefonszám, hibás!";
                    ?>
                </div>
                <input type="submit" name="register" value="Regisztráció">
                <div class="center grid-item">
                    Van már fiókod? <a href="bejelentkezes.php">Jelentkezz be</a>
                </div>
                <div class="center grid-item">
                    <p><span class="required">A </span>-al megjelölt mezők kitöltése kötelező.</p>
                </div>
            </fieldset>
        </form>
    </div>
</main>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>