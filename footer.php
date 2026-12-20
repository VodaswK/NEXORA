</main>

<footer class="alt">
    <div class="konteyner alt-grid">
        <section>
            <h3>NEXORA</h3>
            <p>Oyun ve e-spor dünyasının buluşma noktası.</p>
            <p class="soluk">Sitedeki tüm takım, oyuncu ve haberler kurgusaldır.</p>
        </section>
        <nav aria-label="Alt Menü">
            <h4>Sayfalar</h4>
            <ul>
                <li><a href="haberler.php">Haberler</a></li>
                <li><a href="turnuvalar.php">Turnuvalar</a></li>
                <li><a href="takimlar.php">Takımlar</a></li>
                <li><a href="iletisim.php">İletişim</a></li>
            </ul>
        </nav>
        <address>
            <h4>İletişim</h4>
            <p>E-posta: <a href="mailto:info@nexora.com">info@nexora.com</a></p>
            <p>Adres: Konak, İzmir</p>
        </address>
    </div>
    <small class="telif">&copy; 2026 NEXORA. Tüm hakları saklıdır.</small>
</footer>

<!-- Ortak modal pencere: haber ve turnuva detayları burada açılır -->
<div id="modal" class="modal" onclick="modalKapat(event)" role="dialog" aria-modal="true" aria-labelledby="mBaslik">
    <div class="modal-kutu">
        <button type="button" class="modal-x" onclick="modalKapat()" aria-label="Kapat">✕</button>
        <h3 id="mBaslik"></h3>
        <p id="mDetay"></p>
    </div>
</div>

</body>
</html>
