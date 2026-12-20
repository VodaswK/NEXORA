<?php
$sayfa = "Oyun Haberleri";
require "includes/data.php";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Oyun Haberleri</h2><p>Kategoriye göre filtrele, detay için "Devamını Oku" butonuna bas.</p></header>

        <div class="filtre">
            <button type="button" class="filtre-btn aktif" onclick="haberFiltre('Hepsi', this)">Hepsi</button>
            <button type="button" class="filtre-btn" onclick="haberFiltre('Turnuva', this)">Turnuva</button>
            <button type="button" class="filtre-btn" onclick="haberFiltre('Takım', this)">Takım</button>
            <button type="button" class="filtre-btn" onclick="haberFiltre('Oyun', this)">Oyun</button>
            <button type="button" class="filtre-btn" onclick="haberFiltre('Donanım', this)">Donanım</button>
        </div>

        <div class="grid">
            <?php foreach ($haberler as $h): ?>
            <article class="kart haber-kart" data-kategori="<?php echo $h["kategori"]; ?>">
                <?php echo kapak($h["ikon"], $h["baslik"]); ?>
                <span class="etiket"><?php echo $h["kategori"]; ?></span>
                <h3><?php echo $h["baslik"]; ?></h3>
                <p><?php echo $h["tarih"]; ?> · <?php echo $h["ozet"]; ?></p>
                <button type="button" class="btn" onclick="modalAc(this)"
                    data-baslik="<?php echo htmlspecialchars($h["baslik"]); ?>"
                    data-detay="<?php echo htmlspecialchars($h["detay"]); ?>">Devamını Oku</button>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
