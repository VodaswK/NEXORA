<?php
// NEXORA örnek verileri. Tüm haber, takım ve oyuncular KURGUSALDIR (telif sorunu olmasın diye).
// Sayfalar bu dizileri döngüyle ekrana basar. İçeriği değiştirmek için sadece burayı düzenle.

$haberler = [
  ["id"=>1,"baslik"=>"Nexora Kupası 2027 için kayıtlar açıldı","kategori"=>"Turnuva","ikon"=>"🏆","tarih"=>"12.12.2026","ozet"=>"Dört kategoride takımlar büyük ödül için sahaya çıkıyor.","detay"=>"Nexora Kupası 2027; FPS, MOBA, Battle Royale ve Mobil kategorilerinde düzenlenecek. Kayıtlar 15 Ocak'a kadar açık kalacak, grup aşaması şubat ayında başlayacak."],
  ["id"=>2,"baslik"=>"Neon Wolves yeni kadrosunu tanıttı","kategori"=>"Takım","ikon"=>"🐺","tarih"=>"10.12.2026","ozet"=>"FPS takımı sezona üç yeni oyuncuyla giriyor.","detay"=>"Neon Wolves, sezon öncesi kadrosunu güçlendirdi. Takım kaptanı, yeni oyuncularla birlikte ilk hedeflerinin Nexora Kupası olduğunu söyledi."],
  ["id"=>3,"baslik"=>"Yeni nesil oyuncu klavyeleri ön sipariş aldı","kategori"=>"Donanım","ikon"=>"⌨️","tarih"=>"08.12.2026","ozet"=>"Düşük gecikmeli mekanik klavyeler oyuncuları bekliyor.","detay"=>"Yeni nesil oyuncu klavyelerinde daha hızlı tuş algılama ve kablosuz bağlantıda düşük gecikme öne çıkıyor. Ürünler ocak ayında satışa çıkacak."],
  ["id"=>4,"baslik"=>"Battle Royale kategorisinde yeni sezon başladı","kategori"=>"Oyun","ikon"=>"🪂","tarih"=>"05.12.2026","ozet"=>"Yeni harita ve yeni mod oyunculardan tam not aldı.","detay"=>"Sezon güncellemesiyle birlikte yeni bir harita, yeni ekipmanlar ve sıralamalı mod geldi. Topluluk güncellemeyi olumlu karşıladı."],
  ["id"=>5,"baslik"=>"Mobil e-spor liginde final haftası","kategori"=>"Turnuva","ikon"=>"📱","tarih"=>"01.12.2026","ozet"=>"Mobil kategoride şampiyon bu hafta belli oluyor.","detay"=>"Mobil e-spor liginin final haftasında en iyi dört takım karşılaşacak. Karşılaşmalar hafta sonu platform üzerinden yayınlanacak."],
  ["id"=>6,"baslik"=>"Pixel Foxes MOBA'da zirveye yerleşti","kategori"=>"Takım","ikon"=>"🦊","tarih"=>"28.11.2026","ozet"=>"Üst üste beş galibiyetle liderlik koltuğu el değiştirdi.","detay"=>"Pixel Foxes, haftanın maçını kazanarak puan tablosunun başına yerleşti. Koç, takımın savunma planında yaptığı değişikliklerin işe yaradığını belirtti."]
];

$turnuvalar = [
  ["ad"=>"Nexora Kupası 2027","oyun"=>"Tüm Kategoriler","tarih"=>"20 Şubat 2027","durum"=>"Yaklaşan","odul"=>"250.000 TL","takimlar"=>"Neon Wolves, Pixel Foxes, Storm Riders, Void Hunters"],
  ["ad"=>"Kış Ligi FPS","oyun"=>"FPS","tarih"=>"15 Ocak 2027","durum"=>"Yaklaşan","odul"=>"80.000 TL","takimlar"=>"Neon Wolves, Void Hunters"],
  ["ad"=>"Sonbahar MOBA Serisi","oyun"=>"MOBA","tarih"=>"20 Kasım 2026","durum"=>"Tamamlandı","odul"=>"100.000 TL","takimlar"=>"Pixel Foxes (şampiyon), Storm Riders"],
  ["ad"=>"Mobil Arena Finali","oyun"=>"Mobil","tarih"=>"05 Kasım 2026","durum"=>"Tamamlandı","odul"=>"60.000 TL","takimlar"=>"Storm Riders (şampiyon), Void Hunters"]
];

$takimlar = [
  ["ad"=>"Neon Wolves","oyun"=>"FPS","ikon"=>"🐺","renk"=>"#8257F5"],
  ["ad"=>"Pixel Foxes","oyun"=>"MOBA","ikon"=>"🦊","renk"=>"#00D4FF"],
  ["ad"=>"Storm Riders","oyun"=>"Mobil","ikon"=>"⚡","renk"=>"#F5A524"],
  ["ad"=>"Void Hunters","oyun"=>"Battle Royale","ikon"=>"👾","renk"=>"#F31260"]
];

$oyuncular = [
  ["nick"=>"Kaan_X","takim"=>"Neon Wolves","oyun"=>"FPS","basari"=>"Kış Ligi MVP'si","ikon"=>"🎯"],
  ["nick"=>"LunaFox","takim"=>"Pixel Foxes","oyun"=>"MOBA","basari"=>"Sonbahar Serisi Şampiyonu","ikon"=>"🧙"],
  ["nick"=>"Rüzgar","takim"=>"Storm Riders","oyun"=>"Mobil","basari"=>"Mobil Arena Şampiyonu","ikon"=>"📱"],
  ["nick"=>"Hayalet","takim"=>"Void Hunters","oyun"=>"Battle Royale","basari"=>"Sezonun En Çok Eleme Yapanı","ikon"=>"👻"]
];

$oyunTurleri = [
  ["ad"=>"FPS","aciklama"=>"Birinci şahıs nişancı oyunları","ikon"=>"🎯"],
  ["ad"=>"MOBA","aciklama"=>"Takım stratejisi ve savaş arenası","ikon"=>"⚔️"],
  ["ad"=>"Battle Royale","aciklama"=>"Son kalan kazanır","ikon"=>"🪂"],
  ["ad"=>"Mobil","aciklama"=>"Her yerde oynanan e-spor","ikon"=>"📱"]
];

// Kapak görseli yerine renkli kutu + emoji üretir (erişilebilirlik için aria-label ile)
function kapak($ikon, $etiket, $renk = "#8257F5") {
    return '<div class="kapak" role="img" aria-label="' . htmlspecialchars($etiket) . '" style="--k:' . $renk . '">' . $ikon . '</div>';
}
