<?php
// Bu dosya sadece formdan POST ile gelen veriyle çalışır.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: iletisim.php");
    exit;
}

// 1. Güvenlik süzgeci: trim (boşluk sil) + htmlspecialchars (zararlı kodu etkisiz yap)
$isim  = htmlspecialchars(trim($_POST["isim"]  ?? ""));
$email = trim($_POST["email"] ?? "");
$konu  = htmlspecialchars(trim($_POST["konu"]  ?? ""));
$mesaj = htmlspecialchars(trim($_POST["mesaj"] ?? ""));

// 2. Sunucu tarafı doğrulama (JS atlatılsa bile çalışır)
$hatalar = [];
if ($isim === "" || strlen($isim) > 60)            { $hatalar[] = "İsim boş olamaz (en fazla 60 karakter)."; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL))    { $hatalar[] = "Geçerli bir e-posta adresi girilmedi."; }
if ($konu === "" || strlen($konu) > 80)            { $hatalar[] = "Konu boş olamaz (en fazla 80 karakter)."; }
if (strlen($mesaj) < 10 || strlen($mesaj) > 500)   { $hatalar[] = "Mesaj 10 ile 500 karakter arasında olmalı."; }

$email = htmlspecialchars($email);

// 3. Hata yoksa kayitlar.txt dosyasına yaz (alt satırlar boşluğa çevrilir)
if (count($hatalar) === 0) {
    $satir = date("d.m.Y H:i") . " | " . $isim . " | " . $email . " | " . $konu . " | "
           . str_replace(["\r", "\n"], " ", $mesaj) . "\n";
    file_put_contents("kayitlar.txt", $satir, FILE_APPEND | LOCK_EX);
}

$sayfa = "Mesaj Durumu";
require "includes/header.php";
?>
<section class="bolum">
    <div class="konteyner">
        <div class="onay">
        <?php if (count($hatalar) > 0): ?>
            <h2>Mesaj gönderilemedi</h2><br>
            <ul>
                <?php foreach ($hatalar as $h): ?><li><?php echo $h; ?></li><?php endforeach; ?>
            </ul><br>
            <a href="iletisim.php" class="btn">Forma Dön</a>
        <?php else: ?>
            <h2>Mesajın bize ulaştı ✅</h2>
            <p class="soluk">Gönderdiğin bilgilerin özeti:</p><br>
            <ul>
                <li><strong>İsim:</strong> <?php echo $isim; ?></li>
                <li><strong>E-posta:</strong> <?php echo $email; ?></li>
                <li><strong>Konu:</strong> <?php echo $konu; ?></li>
                <li><strong>Mesaj:</strong> <?php echo $mesaj; ?></li>
            </ul><br>
            <a href="index.php" class="btn">Ana Sayfaya Dön</a>
        <?php endif; ?>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
