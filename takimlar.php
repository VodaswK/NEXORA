<?php
$sayfa = "Takımlar";
require "includes/data.php";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Takımlar</h2><p>NEXORA turnuvalarında yarışan takımlar</p></header>
        <div class="grid grid-4">
            <?php foreach ($takimlar as $tk): ?>
            <article class="kart">
                <?php echo kapak($tk["ikon"], $tk["ad"] . " takım logosu", $tk["renk"]); ?>
                <h3><?php echo $tk["ad"]; ?></h3>
                <p>Kategori: <?php echo $tk["oyun"]; ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
