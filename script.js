console.log("NEXORA sistemi yüklendi.");

/* ==========================================================================
   NEXORA - ANA JAVASCRIPT DOSYASI
   Bu dosya <head> içinde yüklenir (sayfa çizilmeden tema uygulansın diye).
   Bölümler:
   1) Tema   2) Sayfadan çağrılan fonksiyonlar (filtre, SSS, modal)
   3) Sayfa yüklenince çalışanlar (menü, scroll, animasyon, sayaç, form)
   ========================================================================== */

// ==========================================================
// 1. TEMA (koyu / açık) VE TERCİHİ HATIRLAMA
// Seçim tarayıcının localStorage alanına yazılır, sayfa değişse de unutulmaz.
// ==========================================================
const kok = document.documentElement; // <html> etiketi

function temaOku() {
    try { return localStorage.getItem("nexoraTema"); }
    catch (hata) { return null; } // localStorage kapalıysa sorun çıkarma
}
function temaKaydet(deger) {
    try { localStorage.setItem("nexoraTema", deger); }
    catch (hata) { /* kaydedilemezse sadece o oturumda geçerli olur */ }
}

// Temayı uygular: html'e "acik" sınıfını ekler/çıkarır, telefonun adres çubuğu rengini de ayarlar
function temaUygula(acik) {
    kok.classList.toggle("acik", acik);
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) { meta.setAttribute("content", acik ? "#F3F4FA" : "#090B12"); }
}

// Varsayılan tema KOYU. Sadece kayıtlı değer "acik" ise açık tema uygulanır.
// (Sayfa çizilmeden önce çalışır, ekran yanıp sönmesin)
temaUygula(temaOku() === "acik");

// ==========================================================
// 2. HTML'DEN ÇAĞRILAN FONKSİYONLAR (onclick ile)
// ==========================================================

// --- Haber kategorisi filtreleme ---
function haberFiltre(kategori, tiklanan) {
    const kartlar = document.getElementsByClassName("haber-kart");
    for (let i = 0; i < kartlar.length; i++) {
        const kartKategori = kartlar[i].getAttribute("data-kategori");
        if (kategori === "Hepsi" || kartKategori === kategori) {
            kartlar[i].style.display = "block";
            kartlar[i].classList.remove("belir"); // animasyonu yeniden başlat
            void kartlar[i].offsetWidth;
            kartlar[i].classList.add("belir");
        } else {
            kartlar[i].style.display = "none";
        }
    }
    const butonlar = document.getElementsByClassName("filtre-btn");
    for (let i = 0; i < butonlar.length; i++) {
        butonlar[i].classList.remove("aktif");
        butonlar[i].setAttribute("aria-pressed", "false");
    }
    tiklanan.classList.add("aktif");
    tiklanan.setAttribute("aria-pressed", "true");
}

// --- SSS akordeon: aynı anda sadece bir soru açık kalır ---
function sssAc(buton) {
    const oge = buton.parentElement;
    const cevap = oge.querySelector(".sss-cevap");
    const zatenAcik = oge.classList.contains("acik");

    // Önce hepsini kapat
    const hepsi = document.getElementsByClassName("sss-oge");
    for (let i = 0; i < hepsi.length; i++) {
        hepsi[i].classList.remove("acik");
        hepsi[i].querySelector(".sss-cevap").style.maxHeight = null;
        hepsi[i].querySelector(".sss-soru").setAttribute("aria-expanded", "false");
    }
    // Tıklanan kapalıysa aç (yüksekliği içeriğe göre ayarla ki yumuşak açılsın)
    if (!zatenAcik) {
        oge.classList.add("acik");
        cevap.style.maxHeight = cevap.scrollHeight + 30 + "px";
        buton.setAttribute("aria-expanded", "true");
    }
}

// --- Modal pencere ---
let sonTiklananButon = null; // kapanınca odak geri buraya dönsün

function modalAc(buton) {
    sonTiklananButon = buton;
    document.getElementById("mBaslik").textContent = buton.getAttribute("data-baslik");
    document.getElementById("mDetay").textContent = buton.getAttribute("data-detay");
    document.getElementById("modal").classList.add("acik");
    document.body.classList.add("kilitli"); // arka sayfa kaymasın
    document.querySelector(".modal-x").focus();
}

function modalKapat(olay) {
    const modal = document.getElementById("modal");
    // Olay varsa ve tıklanan yer koyu arka plan değilse (yani kutunun içiyse) kapatma
    if (olay && olay.target !== modal) { return; }
    modal.classList.remove("acik");
    document.body.classList.remove("kilitli");
    if (sonTiklananButon) { sonTiklananButon.focus(); }
}

// ==========================================================
// 3. SAYFA YÜKLENİNCE ÇALIŞANLAR
// ==========================================================
document.addEventListener("DOMContentLoaded", function () {

    // ---------- Tema butonu ----------
    const temaBtn = document.getElementById("temaBtn");
    // İkonları CSS değiştirir; burada sadece ekran okuyucu etiketini güncelliyoruz
    function temaButonunuGuncelle() {
        const etiket = kok.classList.contains("acik") ? "Koyu temaya geç" : "Açık temaya geç";
        temaBtn.setAttribute("aria-label", etiket);
        temaBtn.setAttribute("title", etiket);
    }
    temaButonunuGuncelle();
    temaBtn.addEventListener("click", function () {
        const acikOlacak = !kok.classList.contains("acik");
        temaUygula(acikOlacak);                    // anında değişir
        temaKaydet(acikOlacak ? "acik" : "koyu");  // localStorage'a yazılır
        temaButonunuGuncelle();
    });

    // ---------- Mobil menü ----------
    const menuBtn = document.getElementById("menuBtn");
    const anaMenu = document.getElementById("anaMenu");

    function menuDurumu(ac) {
        anaMenu.classList.toggle("acik", ac);
        menuBtn.classList.toggle("acik", ac);
        menuBtn.setAttribute("aria-expanded", ac ? "true" : "false");
    }
    menuBtn.addEventListener("click", function () {
        menuDurumu(!anaMenu.classList.contains("acik"));
    });
    // Linke tıklanınca menü kapansın
    const menuLinkleri = anaMenu.getElementsByTagName("a");
    for (let i = 0; i < menuLinkleri.length; i++) {
        menuLinkleri[i].addEventListener("click", function () { menuDurumu(false); });
    }
    // Menü dışına tıklanınca kapansın
    document.addEventListener("click", function (olay) {
        if (!anaMenu.contains(olay.target) && !menuBtn.contains(olay.target) && !temaBtn.contains(olay.target)) { menuDurumu(false); }
    });
    // Ekran büyüyünce (masaüstü) menü kapalı hale dönsün
    window.addEventListener("resize", function () {
        if (window.innerWidth > 768) { menuDurumu(false); }
    });

    // ---------- Esc tuşu: menü ve modal kapansın ----------
    document.addEventListener("keydown", function (olay) {
        if (olay.key === "Escape") {
            menuDurumu(false);
            if (document.getElementById("modal").classList.contains("acik")) { modalKapat(); }
        }
    });

    // ---------- Scroll: navbar gölgesi ----------
    const ustMenu = document.querySelector(".ust");
    function kaydirmaKontrol() {
        ustMenu.classList.toggle("kaydi", window.scrollY > 10);
    }
    kaydirmaKontrol();
    window.addEventListener("scroll", kaydirmaKontrol);

    // ---------- SSS başlangıç erişilebilirlik ayarı ----------
    const sorular = document.getElementsByClassName("sss-soru");
    for (let i = 0; i < sorular.length; i++) {
        sorular[i].setAttribute("aria-expanded", "false");
    }

    // ---------- Filtre butonları başlangıç durumu ----------
    const filtreButonlari = document.getElementsByClassName("filtre-btn");
    for (let i = 0; i < filtreButonlari.length; i++) {
        filtreButonlari[i].setAttribute("aria-pressed", filtreButonlari[i].classList.contains("aktif") ? "true" : "false");
    }

    // ---------- Sayıların artarak yazılması (istatistik) ----------
    function sayiSay(eleman) {
        const hedef = parseInt(eleman.textContent, 10);
        const sure = 1200; // milisaniye
        const baslangic = performance.now();
        function adim(simdi) {
            const oran = Math.min((simdi - baslangic) / sure, 1);
            eleman.textContent = Math.round(hedef * oran);
            if (oran < 1) { requestAnimationFrame(adim); }
        }
        requestAnimationFrame(adim);
    }

    // ---------- Kaydırınca beliren kartlar ----------
    // reveal sınıfını JS ekler; JS çalışmazsa içerik zaten görünür kalır.
    const hedefler = document.querySelectorAll(".kart, .baslik, .sss-oge, .form, .onay");
    for (let i = 0; i < hedefler.length; i++) {
        hedefler[i].classList.add("reveal");
        // Aynı satırdaki kartlar sırayla gelsin (0, 80, 160, 240 ms)
        const kardesler = Array.prototype.indexOf.call(hedefler[i].parentElement.children, hedefler[i]);
        hedefler[i].style.setProperty("--d", (kardesler % 4) * 80 + "ms");
    }

    if ("IntersectionObserver" in window) {
        const gozlemci = new IntersectionObserver(function (kayitlar) {
            kayitlar.forEach(function (kayit) {
                if (kayit.isIntersecting) {
                    kayit.target.classList.add("gorundu");
                    if (kayit.target.classList.contains("istatistik")) { sayiSay(kayit.target.querySelector("strong")); }
                    gozlemci.unobserve(kayit.target);
                }
            });
        }, { threshold: 0.12 });
        for (let i = 0; i < hedefler.length; i++) { gozlemci.observe(hedefler[i]); }
    } else {
        // Eski tarayıcı: animasyonsuz göster
        for (let i = 0; i < hedefler.length; i++) { hedefler[i].classList.add("gorundu"); }
    }

    // ==========================================================
    // İLETİŞİM FORMU: KARAKTER SAYACI VE DOĞRULAMA
    // (sadece iletisim.php sayfasında form olduğu için kontrol ediyoruz)
    // ==========================================================
    const form = document.getElementById("iletisimForm");
    if (!form) { return; }

    const mesaj = document.getElementById("mesaj");
    const sayac = document.getElementById("sayac");
    const alanlar = ["isim", "email", "konu", "mesaj"];

    // Canlı karakter sayacı (450'yi geçince turuncu olur)
    mesaj.addEventListener("input", function () {
        sayac.textContent = mesaj.value.length + " / 500";
        sayac.classList.toggle("dolu", mesaj.value.length >= 450);
    });

    function hataYaz(id, metin) {
        document.getElementById(id + "Hata").textContent = metin;
        const alan = document.getElementById(id);
        alan.classList.remove("hatali");
        void alan.offsetWidth; // titreme animasyonu tekrar çalışsın
        alan.classList.add("hatali");
        alan.setAttribute("aria-invalid", "true");
    }
    function hataTemizle(id) {
        document.getElementById(id + "Hata").textContent = "";
        const alan = document.getElementById(id);
        alan.classList.remove("hatali");
        alan.removeAttribute("aria-invalid");
    }

    // Kullanıcı yazmaya başlayınca o alanın hatası silinsin
    for (let i = 0; i < alanlar.length; i++) {
        document.getElementById(alanlar[i]).addEventListener("input", function () {
            hataTemizle(alanlar[i]);
        });
    }

    form.addEventListener("submit", function (olay) {
        olay.preventDefault(); // önce kontrol et, sonra gönder
        let ilkHatali = null;  // ilk hatalı alana odaklanmak için

        const isim = document.getElementById("isim").value.trim();
        const email = document.getElementById("email").value.trim();
        const konu = document.getElementById("konu").value.trim();
        const mesajDeger = mesaj.value.trim();

        for (let i = 0; i < alanlar.length; i++) { hataTemizle(alanlar[i]); }

        if (isim === "") {
            hataYaz("isim", "Lütfen adınızı yazın.");
            ilkHatali = ilkHatali || "isim";
        }

        const emailKalibi = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // yazı@yazı.yazı biçimi
        if (email === "") {
            hataYaz("email", "E-posta boş bırakılamaz.");
            ilkHatali = ilkHatali || "email";
        } else if (!emailKalibi.test(email)) {
            hataYaz("email", "Geçerli bir e-posta girin (örn: ornek@mail.com).");
            ilkHatali = ilkHatali || "email";
        }

        if (konu === "") {
            hataYaz("konu", "Lütfen bir konu yazın.");
            ilkHatali = ilkHatali || "konu";
        }

        if (mesajDeger === "") {
            hataYaz("mesaj", "Mesaj boş bırakılamaz.");
            ilkHatali = ilkHatali || "mesaj";
        } else if (mesajDeger.length < 10) {
            hataYaz("mesaj", "Mesaj en az 10 karakter olmalı.");
            ilkHatali = ilkHatali || "mesaj";
        }

        if (ilkHatali) {
            document.getElementById(ilkHatali).focus(); // kullanıcıyı hatalı alana götür
        } else {
            form.submit(); // her şey doğruysa islem.php'ye POST ile gider
        }
    });
});
