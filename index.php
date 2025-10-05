<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>FootSneakers</title>
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<header id="teteje">
    <div class="top-header">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="php/profil.php">Profil</a>
            <a href="php/kosar.php">Kosár</a>
        <?php else: ?>
            <img src='image/bejelenkezesikon.png' alt="bejelenkezesikon.png" width="30" height="30">
            <a href="php/bejelentkezes.php">Bejelentkezés</a>
            <img src='image/regisztracioikon.jpg' alt="regisztracioikon.jpg" width="30" height="30">
            <a href="php/regiszter.php">Regisztráció</a>
        <?php endif; ?>
    </div>
    <h1 class="center">SneakersFoot</h1>
</header>
<nav>
    <ul>
        <li>
            <a href="index.php">Főoldal</a>
        </li>
        <li>
            <a href="php/kinalat.php">Cipő kínálat</a>
        </li>
        <li>
            <a href="php/informacio.php">Információ</a>
        </li>
        <li>
            <a href="php/chat.php">Chat</a>
        </li>
    </ul>
</nav>
<footer>
    <p class="center"> SneakersFoot 2024-2025</p>
</footer>
<section>
    <div class="box">
    <h2>Bemutatkozás</h2>
    <p>Üdvözöllek a SneakersFoot weboldalon!</p>
    <p>Ezen az oldalon sok fajta cipőt találsz, minden féle méretben. Sok fajta híres, különleges és fiatalos cipőt lehet rendelni az oldalon.
    Első sorban a fiataloknak ajánljuk, de korhatár nélküli a webes felület. Az oldalon egy kisebb cipő történeteket lehet olvasni.</p>
        <div class="container">
            <div class="feature">
                <img src='image/michealjordan.png' alt="Kiemelt Sneaker Modell">
                <div>
                    <h2 class="feature-title">Jordan 1 Retro High</h2>
                    <p class="feature-desc"><b>Michael Jordan</b> az Adidasszal akart szerződni, mivel ez volt a kedvenc márkája. Az események fordulata azonban a tornacipők történetének legnagyobb változását hozta létre. Michael Jordan Nike Air Force Sneakerje 1985-ben debütált, és a popkultúra legendájává vált. A cipőt nem csak a sportra, hanem a mindennapi életre is forgalmazták. Jordan tömeges vonzereje tette a tornacipőt kívánatossá a sportoló rajongói számára, akik ugyanazt a cipőt akarták viselni, mint bálványuk.</p>
                  </div>
            </div>
            <div class="container">
                <div class="feature">
                    <img src='image/rihannapuma.jpg' alt="Kiemelt Sneaker Modell">
                    <div>
                        <h2 class="feature-title">Puma x Rihanna Creeper Velvet</h2>
                        <p class="feature-desc"><b>Rihanna</b> és a PUMA együttműködése meghatározó pillanat volt a divatiparban és a tornacipők történetében. Nemcsak női szórakoztató sztár, de 2016-ban a márka kreatív igazgatójává is kinevezték. Márkája újjáélesztette a csökkenő eladásokkal rendelkező PUMA-t.</p>
                    </div>
                </div>
        </div>
            <div class="container">
                <div class="feature">
                    <img src='image/travisnike.png' alt="Kiemelt Sneaker Modell">
                    <div>
                        <h2 class="feature-title">Nike Air Force 1 'Cactus Jack</h2>
                        <p class="feature-desc"><b>Travis Scott</b>, a híres amerikai rapper és producer, és a Nike közötti együttműködés egyike a sneaker kultúra legkiemelkedőbb partnerségeinek az elmúlt években. Travis Scott első jelentősebb együttműködése a Nike-val 2017-ben kezdődött, amikor először dolgoztak együtt a Nike Air Force 1 'Cactus Jack' modellen. Ez a modell Scott Texas állambeli gyökereit ünnepelte, egyedi részletekkel és textúrákkal, ami azonnali siker lett a rajongók körében.</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="feature">
                    <img src='image/lebron.jpg' alt="Kiemelt Sneaker Modell">
                    <div>
                        <h2 class="feature-title">Nike LeBron 19</h2>
                        <p class="feature-desc"><b>LeBron James</b> profi karrierje kezdetén, még gimnazista korában, írt alá szerződést a Nike-val 2003-ban, amely az egyik legnagyobb összegű kezdő szerződés volt a sportcipő iparban.LeBron James cipőinek sorozata, a Nike LeBron sorozat, számos modellt foglal magában, kezdve az Air Zoom Generation-től, amely az ő első hivatalos signature cipője volt, egészen a legújabb LeBron 19-ig és tovább.</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="feature">
                    <img src='image/kobenike.png' alt="Kiemelt Sneaker Modell">
                    <div>
                        <h2 class="feature-title">Nike Zoom Kobe 1</h2>
                        <p class="feature-desc"><b>Kobe Bryant</b> karrierje elején Adidas cipőkkel kezdett, de 2003-ban átváltott a Nike-hoz, ami mérföldkő volt mind a karrierjében, mind a sportcipőiparban. A Nike-val való együttműködése alatt Kobe számos signature sneaker sorozatot kapott, amelyek innovációval és egyedi stílussal bővítették a kosárlabda cipők világát. A Kobe Bryant által inspirált Nike cipők sorozata, a Nike Kobe sorozat, számos modellt és iterációt foglal magában. Az első modell, a Nike Zoom Kobe 1, 2006-ban debütált, és ezután minden évben új modell érkezett, egészen a Kobe 11-ig, ami Kobe aktív pályafutásának utolsó modellje volt.</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="feature">
                    <img src='image/jay-zcarter.png' alt="Kiemelt Sneaker Modell">
                    <div>
                        <h2 class="feature-title">S. Carter Collection by Rbk</h2>
                        <p class="feature-desc"><b>Jay-Z</b>, az amerikai rapper, zenei producer és vállalkozó, bár nem olyan szorosan kötődik a sneaker kultúrához, mint más sportolók vagy előadók, mégis van néhány jelentős együttműködése a sportcipő márkákkal. Az egyik legemlékezetesebb közülük a Reebokkal való partnerség, ami a S. Carter sneaker kollekciót hozta létre. Jay-Z és a Reebok közötti együttműködés 2003-ban kezdődött, ami abban az időben egy meglehetősen újszerű lépés volt a sneaker iparban, mivel Jay-Z az első nem sportoló híresség volt, aki saját névvel ellátott sneaker kollekciót kapott egy nagy sportcipő márkától</p>
                    </div>
                </div>
            </div>
        <div class="header2">
            <h2>Sneaker Legend - Történetek és Blogbejegyzések</h2>
        </div>
        <div class="stories-container">
            <div class="card">
                <div class="card-content">
                    <h2 class="card-title">A Sneaker Kultúra Fejlődése</h2>
                    <p class="card-text">A sneakerek bölcsőjének egyértelműen az amerikai kosárlabdázást tekinthetjük. Az 1950-es évek előtt egy cipőnek csak a funkciója számított, a kinézete aligha. Ekkor még gym-shoe volt a nevük, később kezdték sneakereknek hívni őket.</p>
                    <a href="https://www.ideak.info/2021/06/18/mi-is-az-a-sneaker-kultura/" class="read-more">Tovább olvasom</a>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h2 class="card-title">Nike SuperRep Család</h2>
                    <p class="card-text">Vedd fel a Nike SuperRep család egyik tagját és élvezd a fantasztikus edzéseket. Ebben a cikkben bemutatjuk a Nike SuperRep kollekció tagjait és segítünk választani aszerint, hogy milyen sportot űzöl és mi a fontos számodra egy edzőcipőben.</p>
                    <a href="https://top4sport.hu/pg/nike-superrep-family" class="read-more">Tovább olvasom</a>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h2 class="card-title">Kényelmes a Nike Air?</h2>
                    <p class="card-text">A Nike Air kényelmesek, köszönhetően a bennük tárolt "levegőegységeknek". Ezek az egységek alapvetően sűrített levegőből állnak, nitrogénben, rugalmas műanyagban tárolva. Feladatuk, hogy extra csillapítást, ütéselnyelést és fokozott kényelmet biztosítsanak, így a Nike Air rendkívül kényelmes hosszú sétákhoz és túrákhoz.</p>
                    <a href="https://freakyshoes.com/hu/blogs/hir-1/nike-air-kenyelmes" class="read-more">Tovább olvasom</a>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h2 class="card-title">Hogyan határozható meg a cipők költsége?</h2>
                    <p class="card-text">Tisztában vagyunk vele, hogy a tornacipők árának meghatározása kihívást jelenthet Önnek, mivel sok tényezőtől függ. Ennek ellenére becslést készíthet a különböző feltételek elemzésével.</p>
                    <a href="https://freakyshoes.com/hu/blogs/hir-1/hogyan-lehet-meghatarozni-a-cipok-koltseget-a-11-legfontosabb-tenyezo" class="read-more">Tovább olvasom</a>
                </div>
            </div>
        </div>
        <div id="video">
            <h2>Sneaker promo video:</h2>
            <video autoplay loop width="800" height="450">
                <source src='video/sneakervideo.mp4' type="video/mp4" class="video"/>Ez a szöveg akkor jelenik meg, ha a böngésző nem támogatja a videóállományok beágyazását.
            </video>

        </div>
    </div>
    </div>
</section>
</body>
