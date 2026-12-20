<?php
$sayfa = "Ana Sayfa";
require "includes/data.php";
require "includes/header.php";
?>
<!-- HERO -->
<section class="hero">
    <span class="orb orb-1" aria-hidden="true"></span>
    <span class="orb orb-2" aria-hidden="true"></span>
    <div class="konteyner">
        <span class="hero-rozet">🎮 Gaming &amp; Esports Hub</span>
        <h1>Oyun Dünyasının <span>Merkezine</span> Hoş Geldin</h1>
        <p>Oyun haberleri, e-spor turnuvaları, takımlar ve oyuncular tek platformda.</p>
        <a href="haberler.php" class="btn">Haberlere Git</a>
        <a href="turnuvalar.php" class="btn btn-cizgili">Turnuvalar</a>
    </div>
</section>

<!-- POPÜLER OYUN TÜRLERİ -->
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Popüler Kategoriler</h2><p>En çok takip edilen e-spor türleri</p></header>
        <div class="grid grid-4">
            <?php foreach ($oyunTurleri as $tur): ?>
            <article class="kart">
                <?php echo kapak($tur["ikon"], $tur["ad"] . " kategorisi"); ?>
                <h3><?php echo $tur["ad"]; ?></h3>
                <p><?php echo $tur["aciklama"]; ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ÖNE ÇIKAN HABERLER (ilk 3 haber) -->
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Öne Çıkan Haberler</h2></header>
        <div class="grid">
            <?php for ($i = 0; $i < 3; $i++): $h = $haberler[$i]; ?>
            <article class="kart">
                <?php echo kapak($h["ikon"], $h["baslik"]); ?>
                <span class="etiket"><?php echo $h["kategori"]; ?></span>
                <h3><?php echo $h["baslik"]; ?></h3>
                <p><?php echo $h["ozet"]; ?></p>
                <a href="haberler.php" class="btn">Tüm Haberler</a>
            </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- YAKLAŞAN TURNUVALAR -->
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Yaklaşan Turnuvalar</h2></header>
        <div class="grid">
            <?php foreach ($turnuvalar as $t): if ($t["durum"] === "Yaklaşan"): ?>
            <article class="kart">
                <span class="durum">● <?php echo $t["durum"]; ?></span>
                <h3><?php echo $t["ad"]; ?></h3>
                <p><?php echo $t["tarih"]; ?> · Ödül: <?php echo $t["odul"]; ?></p>
            </article>
            <?php endif; endforeach; ?>
        </div>
    </div>
</section>

<!-- ÖNE ÇIKAN TAKIMLAR -->
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Öne Çıkan Takımlar</h2></header>
        <div class="grid grid-4">
            <?php foreach ($takimlar as $tk): ?>
            <article class="kart">
                <?php echo kapak($tk["ikon"], $tk["ad"] . " takım logosu", $tk["renk"]); ?>
                <h3><?php echo $tk["ad"]; ?></h3>
                <p><?php echo $tk["oyun"]; ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- İSTATİSTİKLER (sayılar dizilerden otomatik hesaplanır) -->
<section class="bolum">
    <div class="konteyner">
        <div class="grid grid-4">
            <div class="kart istatistik"><strong><?php echo count($takimlar); ?></strong>Takım</div>
            <div class="kart istatistik"><strong><?php echo count($oyuncular); ?></strong>Oyuncu</div>
            <div class="kart istatistik"><strong><?php echo count($turnuvalar); ?></strong>Turnuva</div>
            <div class="kart istatistik"><strong><?php echo count($haberler); ?></strong>Haber</div>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
