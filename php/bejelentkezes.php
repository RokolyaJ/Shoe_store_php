<?php
session_start();
if (isset($_SESSION["username"])) {
    header("Location: profil.php");
    exit;
}

require_once 'functions.php';
$users = load_data('\..\txt\users.json');

$errors = [];
if(isset($_POST["login"])){
    $username = $_POST["username"];
    $password = $_POST["password"];


    if (trim($username) === ""){
        $errors[] = "empty_username";
    }


    if (trim($password) === ""){
        $errors[] = "empty_password";
    }


    if(count($errors) === 0){
    $login_successful = false;
    foreach ($users["users"] as $user) {
        if($user["username"] === $username && password_verify($password, $user["password"])){
            $_SESSION["username"] = $username;
            $_SESSION["data"] = array(
                "email" => $user["email"],
                "full-name" => $user["full-name"],
                "number" => $user["number"],
                "password" => $user["password"],
                "address" => $user["address"],
                "town" => $user["town"],
                "country"=>$user["country"]
            );
            $login_successful = true;
            break;
            }
        }
    if (!$login_successful) {
        $errors[] = "invalid_user";
        }
    }

}

if (isset($_SESSION["username"])){
    load_cart($_SESSION["username"]);
    header("Location: profil.php");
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
        <img src='../image/bejelenkezesikon.png' alt="bejelenkezesikon.png" width="30" height="30">
        <a>Bejelentkezés</a>
        <img src='../image/regisztracioikon.jpg' alt="regisztracioikon.jpg" width="30" height="30">
        <a href="regiszter.php">Regisztráció</a>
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
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
<main class="slide-right" id="login">
    <div class="form-container slide-up">
        <h2 class="center">Bejelentkezés</h2>
        <img src="../image/profile/profil.png" alt="profil.png" class="icon">

        <form method="post" autocomplete="off">
            <label for="username-label">Felhasználónév: </label>
            <input type="text" name="username" id="username-label">
            <div class="error">
                <?php
                if(in_array("empty_username",$errors)) echo "A mező kitöltése kötelező!";
                ?>
            </div>
            <label for="password-label">Jelszó: </label>
            <input type="password" name="password" id="password-label">
            <div class="error">
                <?php
                if(in_array("empty_password",$errors)) echo "A mező kitöltése kötelező!";
                if(in_array("invalid_user",$errors)) echo "Hibás felhasználónév, vagy jelszó!";
                ?>
            </div>
            <input type="submit" name="login" value="Bejelentkezés">

            <div class="center">
                Nincs még fiókod? <a href="regiszter.php">Regisztráció</a>
            </div>

        </form>
    </div>
</main>