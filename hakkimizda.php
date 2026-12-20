<?php
$sayfa = "Hakkımızda";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>Hakkımızda</h2><p>NEXORA, oyun ve e-spor dünyasını tek çatı altında toplamak için kuruldu.</p></header>
        <div class="grid">
            <article class="kart"><h3>🎯 Misyon</h3><p>Oyunculara güncel haberleri, turnuva bilgilerini ve takım profillerini tek yerden sunmak.</p></article>
            <article class="kart"><h3>🚀 Vizyon</h3><p>Türkiye'nin en kapsamlı oyun ve e-spor topluluk platformu olmak.</p></article>
            <article class="kart"><h3>⚡ Özellikler</h3><p>Haber filtreleme, turnuva takvimi, takım ve oyuncu profilleri, koyu/açık tema.</p></article>
        </div>

        <header class="baslik" style="margin-top:60px"><h2>Sıkça Sorulan Sorular</h2></header>
        <div style="max-width:700px">
            <article class="sss-oge"><button type="button" class="sss-soru" onclick="sssAc(this)">NEXORA ücretli mi?</button><p class="sss-cevap">Hayır, platformu ücretsiz kullanabilirsin.</p></article>
            <article class="sss-oge"><button type="button" class="sss-soru" onclick="sssAc(this)">Turnuvalara nasıl katılırım?</button><p class="sss-cevap">Takım kaydı için İletişim sayfasındaki formu doldurman yeterli.</p></article>
            <article class="sss-oge"><button type="button" class="sss-soru" onclick="sssAc(this)">Haberler gerçek mi?</button><p class="sss-cevap">Bu site bir ders projesidir, tüm içerik kurgusaldır.</p></article>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
