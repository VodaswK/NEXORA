<?php
$sayfa = "Turnuvalar";
require "includes/data.php";
require "includes/header.php";
$gruplar = ["Yaklaşan", "Tamamlandı"];
?>
<section class="bolum">
    <div class="konteyner">
        <?php foreach ($gruplar as $grup): ?>
        <header class="baslik"><h2><?php echo $grup === "Yaklaşan" ? "Yaklaşan Turnuvalar" : "Tamamlanan Turnuvalar"; ?></h2></header>
        <div class="grid" style="margin-bottom:50px">
            <?php foreach ($turnuvalar as $t): if ($t["durum"] === $grup): ?>
            <article class="kart">
                <span class="durum <?php echo $grup === "Tamamlandı" ? "bitti" : ""; ?>">● <?php echo $t["durum"]; ?></span>
                <h3><?php echo $t["ad"]; ?></h3>
                <p><?php echo $t["oyun"]; ?> · <?php echo $t["tarih"]; ?><br>Ödül: <?php echo $t["odul"]; ?></p>
                <button type="button" class="btn" onclick="modalAc(this)"
                    data-baslik="<?php echo htmlspecialchars($t["ad"]); ?>"
                    data-detay="<?php echo htmlspecialchars("Tarih: " . $t["tarih"] . " | Kategori: " . $t["oyun"] . " | Ödül: " . $t["odul"] . " | Katılımcı takımlar: " . $t["takimlar"]); ?>">Detaylar</button>
            </article>
            <?php endif; endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require "includes/footer.php"; ?>
