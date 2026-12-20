<?php
$sayfa = "İletişim";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <header class="baslik"><h2>İletişim</h2><p>Sorularını, önerilerini ve turnuva başvurularını bize yaz.</p></header>

        <!-- novalidate: tarayıcı kontrolü kapalı, kontrolü JS yapıyor -->
        <form id="iletisimForm" class="form" action="islem.php" method="POST" novalidate>
            <div class="form-satir">
                <label for="isim">İsim</label>
                <input type="text" id="isim" name="isim" placeholder="Adın">
                <small class="hata" id="isimHata"></small>
            </div>
            <div class="form-satir">
                <label for="email">E-posta</label>
                <input type="text" id="email" name="email" placeholder="ornek@mail.com">
                <small class="hata" id="emailHata"></small>
            </div>
            <div class="form-satir">
                <label for="konu">Konu</label>
                <input type="text" id="konu" name="konu" placeholder="Örn: Turnuva başvurusu">
                <small class="hata" id="konuHata"></small>
            </div>
            <div class="form-satir">
                <label for="mesaj">Mesaj</label>
                <textarea id="mesaj" name="mesaj" rows="5" maxlength="500" placeholder="Mesajını yaz..."></textarea>
                <small id="sayac" class="soluk">0 / 500</small>
                <small class="hata" id="mesajHata"></small>
            </div>
            <button type="submit" class="btn">Gönder</button>
        </form>
    </div>
</section>
<?php require "includes/footer.php"; ?>
