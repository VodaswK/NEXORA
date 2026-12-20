<?php
// Tüm sayfaların ortak üst kısmı. $sayfa değişkeni başlık için kullanılır.
$sayfa = $sayfa ?? "Ana Sayfa";
$aktif = basename($_SERVER["PHP_SELF"]);

function menuOge($dosya, $ad) {
    global $aktif;
    $sinif = ($aktif === $dosya) ? ' class="aktif"' : '';
    echo '<li><a href="' . $dosya . '"' . $sinif . '>' . $ad . '</a></li>';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="NEXORA: oyun haberleri, e-spor turnuvaları, takımlar ve oyuncular tek platformda.">
    <title><?php echo $sayfa; ?> | NEXORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="theme-color" content="#090B12">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>
<header class="ust">
    <div class="konteyner">
        <a href="index.php" class="logo"><img src="images/logo.svg" alt="NEXORA logosu"> NEXORA</a>

        <nav aria-label="Ana Menü" id="anaMenu">
            <ul>
                <?php
                menuOge("index.php", "Ana Sayfa");
                menuOge("haberler.php", "Haberler");
                menuOge("turnuvalar.php", "Turnuvalar");
                menuOge("takimlar.php", "Takımlar");
                menuOge("oyuncular.php", "Oyuncular");
                menuOge("hakkimizda.php", "Hakkımızda");
                menuOge("iletisim.php", "İletişim");
                ?>
            </ul>
        </nav>

        <div class="sag">
            <button type="button" id="temaBtn" class="btn btn-cizgili tema-btn" aria-label="Açık temaya geç" title="Temayı değiştir">
                <!-- Güneş: koyu modda görünür (tıklayınca açık moda geçer) -->
                <svg class="ikon-gunes" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <!-- Ay: açık modda görünür (tıklayınca koyu moda geçer) -->
                <svg class="ikon-ay" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
            </button>
            <button type="button" id="menuBtn" class="menu-btn" aria-label="Menüyü aç/kapat" aria-expanded="false" aria-controls="anaMenu"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
<main>
