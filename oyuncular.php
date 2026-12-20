<?php
$sayfa = "Oyuncu Profilleri";
require "includes/data.php";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Oyuncu Profilleri</h2><p>Sahnenin öne çıkan isimleri</p></header>
        <div class="grid grid-4">
            <?php foreach ($oyuncular as $o): ?>
            <article class="kart">
                <?php echo kapak($o["ikon"], $o["nick"] . " oyuncu avatarı"); ?>
                <h3><?php echo $o["nick"]; ?></h3>
                <p><?php echo $o["takim"]; ?> · <?php echo $o["oyun"]; ?></p>
                <span class="etiket">🏅 <?php echo $o["basari"]; ?></span>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
