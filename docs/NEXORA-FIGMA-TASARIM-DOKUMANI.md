# NEXORA – Arayüz Tasarım Dokümanı

## Proje hakkında

NEXORA, oyun ve e-spor içeriklerini tek bir yerde toplamak amacıyla hazırlanan bir web platformu konseptidir. Sitede oyun haberleri, turnuvalar, takımlar ve oyuncularla ilgili içeriklere ulaşılması hedeflenir. Tasarımda bu içeriklerin kolay bulunması ve sayfalar arasında rahat gezinilmesi ön planda tutulmuştur.

Bu doküman, NEXORA arayüzünde kullanılan görsel yaklaşımı ve sayfa düzenini açıklar. Figma üzerinde hazırlanacak masaüstü ve mobil ekranlar için tasarım referansı olarak kullanılacaktır.

## Görsel yaklaşım

Platformun oyun ve e-spor temasını yansıtması için koyu renkli bir arayüz tercih edilmiştir. Koyu zemin, içerik kartlarının ve vurgu renklerinin daha belirgin görünmesini sağlar. Mor ana renk, mavi-turkuaz vurgu rengiyle birlikte kullanılarak arayüze canlı bir görünüm kazandırır.

### Renk paleti

| Kullanım | Renk | HEX |
|---|---|---|
| Ana arka plan | Koyu lacivert-siyah | `#090B12` |
| Kart ve panel zemini | Koyu mavi-gri | `#171B2B` |
| Ana vurgu | Mor | `#8257F5` |
| İkincil vurgu | Turkuaz | `#00D4FF` |
| Ana metin | Kırık beyaz | `#F5F5FA` |

Mor renk, önemli butonlarda ve aktif menü öğelerinde kullanılır. Turkuaz ise küçük vurgular, etiketler ve ikincil etkileşimlerde tercih edilir. Metin ile arka plan arasında okunabilirliği koruyacak kontrast hedeflenmiştir.

### Yazı karakteri ve biçimlendirme

Arayüz genelinde **Inter** yazı karakteri kullanılacak şekilde tasarlanmıştır. Başlıklarda kalın, gövde metinlerinde normal ağırlık tercih edilir.

- Ana sayfa başlığı: 52 px, kalın
- Bölüm başlıkları: 30 px, kalın
- Kart başlıkları: 20–22 px, yarı kalın
- Gövde metni: 16 px, normal
- Küçük etiket ve yardımcı metinler: 13–14 px

Kart ve butonlarda yaklaşık 16 px köşe yuvarlaklığı kullanılır. Bölümler arasında yeterli boşluk bırakılarak sayfanın sıkışık görünmesi önlenir.

## Sayfa düzeni

### Üst menü

Üst menüde sol tarafta NEXORA logosu ve marka adı bulunur. Masaüstü görünümünde ana sayfa, haberler, turnuvalar, takımlar, oyuncular, hakkımızda ve iletişim bağlantıları yatay biçimde sıralanır. Tema değiştirme kontrolü menünün sağ tarafında yer alır.

Mobil görünümde yatay bağlantılar gizlenir ve menü bir açılır menü kontrolü üzerinden sunulur. Logo görünür kalır; böylece kullanıcı bulunduğu platformu kolayca tanıyabilir.

### Karşılama alanı

Ana sayfanın ilk bölümünde “Oyun Dünyasının Merkezine Hoş Geldin” başlığı yer alır. Başlığın altında NEXORA'nın oyun ve e-spor içeriklerini bir araya getirdiğini açıklayan kısa bir metin bulunur. Kullanıcıyı içeriklere yönlendirmek için iki eylem butonu kullanılır.

Bu bölümde koyu zemin üzerinde mor ve mavi tonlarında yumuşak bir renk geçişi tercih edilir. Başlık, sayfanın ilk bakışta fark edilen ana öğesidir.

### İçerik kartları

Haber, turnuva, takım ve oyuncu içerikleri kart düzeniyle gösterilir. Kartlarda görsel veya kapak alanı, kategori etiketi, başlık ve kısa açıklama bulunur. Kartın tamamında tutarlı boşluklar ve aynı köşe yuvarlaklığı kullanılır.

Geniş ekranlarda kartlar üç veya dört sütunlu bir ızgarada sıralanabilir. Tablet görünümünde sütun sayısı azaltılır; dar mobil ekranda kartlar tek sütun halinde gösterilir.

### Ana sayfa bölümleri

Ana sayfada içeriklerin aşağıdaki sırayla sunulması planlanmıştır:

1. Karşılama alanı
2. Popüler kategoriler
3. Öne çıkan haberler
4. Güncel turnuvalar
5. Takımlar
6. Platform istatistikleri

Bölüm başlıkları ve kart yapıları arasında görsel tutarlılık korunur. İstatistik alanında dört kısa bilgi kutusu kullanılması planlanmıştır.

### Alt bilgi alanı

Sayfanın sonunda marka hakkında kısa bir açıklama, site içi bağlantılar ve iletişim bilgileri bulunur. Masaüstünde bu içerikler üç sütun halinde düzenlenir. Mobil ekranda sütunlar alt alta geçer.

## Ekran boyutlarına uyarlama

Tasarım masaüstü ve mobil kullanım dikkate alınarak hazırlanacaktır. Masaüstü tasarım için 1440 px genişlik, mobil tasarım için 390 px genişlik referans alınır. Ara ekranlarda içerik genişlikleri ve kart sütunları ekran boyutuna göre daraltılır.

- **Masaüstü:** Yatay gezinme menüsü ve çok sütunlu kart düzeni.
- **Tablet:** Daha az kart sütunu ve daraltılmış yatay boşluklar.
- **Mobil:** Açılır gezinme menüsü, tek sütunlu kartlar ve alt alta sıralanan footer alanları.

Sayfa genelinde yatay taşma oluşmaması, metinlerin rahat okunması ve butonların dokunmatik kullanım için yeterli büyüklükte olması gözetilir.

## Bileşenlerde tutarlılık

Menü bağlantıları, butonlar, kategori etiketleri ve içerik kartları site genelinde aynı görsel kuralları izler. Birincil eylemler mor renkle, ikincil vurgular turkuazla gösterilir. Kartların başlık, açıklama ve etiket konumları sayfalar arasında mümkün olduğunca aynı tutulur.

## Figma çalışması

Bu doküman tasarım kararlarını ve ekran düzenini tanımlar; tek başına tamamlanmış bir Figma dosyası veya prototip değildir. Teslim öncesinde Figma üzerinde en az bir masaüstü ve bir mobil ekran hazırlanmalı, sayfa bölümleri bu dokümana göre yerleştirilmeli ve paylaşılabilir Figma bağlantısı proje README dosyasına eklenmelidir.
