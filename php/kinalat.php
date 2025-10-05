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
            <img src="../image/AirJordan4RetroFrozenMoments.jpg" alt="Air Jordan 4 Retro Frozen Moments">
        </button>
        <p class="termek-nev">Air Jordan 4 Retro Frozen Moments</p>
        <p class="termek-ar">138.990 Ft</p>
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

    <div class="termek-item">
        <button class="termek-info-gomb">
            <img src="../image/YeezyFoamRnnrSand.jpg" alt="Yeezy Foam Rnnr Sand">
        </button>
        <p class="termek-nev">Yeezy Foam Rnnr Sand</p>
        <p class="termek-ar">123.980 Ft</p>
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
            <img src="../image/YeezyBoost350V2MXOat.jpg" alt="Yeezy Boost 350 V2 MX Oat">
        </button>
        <p class="termek-nev">Yeezy Boost 350 V2 MX Oat</p>
        <p class="termek-ar">170.990 Ft</p>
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
            <img src="../image/NikeAirForce1'07WhiteBlackPebbledLeather.jpg" alt="Nike Air Force 1 '07 White Black Pebbled Leather">
        </button>
        <p class="termek-nev">Nike Air Force 1 '07 White Black Pebbled Leather</p>
        <p class="termek-ar">56.980 Ft</p>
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
            <img src="../image/NikeDunkLowPatentHaloween.jpg" alt="Nike Dunk Low Patent Haloween">
        </button>
        <p class="termek-nev">Nike Dunk Low Patent Haloween</p>
        <p class="termek-ar">95.980 Ft</p>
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
            <img src="../image/NewBalance550WhiteSummerFog.jpg" alt="New Balance 550 White Summer Fog">
        </button>
        <p class="termek-nev">New Balance 550 White Summer Fog</p>
        <p class="termek-ar">79.890 Ft</p>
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
