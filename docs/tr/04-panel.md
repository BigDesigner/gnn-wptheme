# 4. GNN Tema Paneli

Tüm tema ayarları ve site araçları WordPress yönetim menüsündeki **GNN → Tema Ayarları** altında yer alır.

![GNN Tema Paneli genel görünüm](screenshots/04-panel-overview.png)

## Panel Üst Çubuğu, Arama ve Yönetim Menüsü

- **Ayarları Kaydet**: Ayar sekmelerinde (**Renkler ve düğmeler**, **Yazı tipleri**, **Üst Bölüm**, **Alt Bölüm**, **Sayfalar**, **Blog**, **Genel**, **Özel kod**) yapılan değişiklikleri kaydeder. Alt kaydetme çubuğu kaydedilmemiş değişiklik durumunu gösterir.
- **Siteyi görüntüle**: Sitenizi yeni sekmede açar.
- **Güncellemeleri kontrol et / X.Y.Z sürümüne güncelle**: **Gelişmiş** sekmesinde tema güncellemeleri açıkken üst çubukta görünür.
- **Ayarlarda ara…**: Sekmelerdeki ayar gruplarını anahtar sözcükle filtreler.
- **GNN alt menüleri**: WordPress yan menüsündeki **GNN** altında **Ortak Bloklar**, **Portföy**, **Ürünler**, **Galeri** ve **Slider** listelerine doğrudan ulaşabilirsiniz. Bu içerik listeleri için **GNN Content** eklentisinin etkin olması gerekir.

---

## Panel Sekmeleri

Panel yan menüsü **Başlangıç** sekmesiyle başlar; ardından dört grup (**Görünüm**, **İçerik**, **Site**, **Gelişmiş**) ve en altta **İçerik kitaplığı** kısayolları gelir.

### Başlangıç
Kurulum ilerleme listenizi (**Sitenizi kurun**), hızlı işlem kartlarını (**Neyi değiştirmek istiyorsunuz?**) ve Tema, WordPress, Elementor, WooCommerce ile GNN Content için **Durum** özetini gösterir.

---

### Görünüm

#### Renkler ve düğmeler
Koyu ve Açık mod renk çiftlerini (**Vurgu rengi**, **Vurgu üzerindeki metin**, **Sayfa arka planı**, **Kart / panel arka planı**, **Alternatif yüzey arka planı**, **Birincil metin**, **Soluk metin**, **Kenarlıklar / ayırıcılar**), 6 adlandırılmış **Buton Stilleri** yuvasını (`.gnn-btn-style-1`–`.gnn-btn-style-6`), **Şekiller ve boşluklar** ayarlarını (köşe yuvarlaklığı, düğme yuvarlaklığı ve iç boşluğu, bölüm boşluğu, yüzey gölgesi), **Form alanları** ve 6 **Global renkler** alanını yönetir. Bkz. [06. Renkler ve Yazı Tipleri](06-colors-fonts.md).

#### Yazı tipleri
Yerel yazı tiplerini (`Manrope`, `Space Grotesk`, sistem yazı tipleri veya yüklenen `.woff2` dosyası), öğe bazında isteğe bağlı Google Fonts seçimini (`H1`–`H6`, `Paragraf`), **İkonlar** (**Google Material Symbols’ı yükle**), **Yazı tipi dosyaları ve boyutları** ve öğe bazlı duyarlı **Tipografi** ayarlarını yönetir. Bkz. [06. Renkler ve Yazı Tipleri](06-colors-fonts.md).

#### Üst Bölüm
Üstte sabit kalan **Canlı önizleme** kartını ve sekiz ayar kartını içerir: **Düzen**, **Öğeler**, **Menüler**, **Logo**, **Üst çubuk**, **Renkler**, **Mobil** ve **Gelişmiş**. Bkz. [05. Üst Bölüm, Menüler ve Alt Bölüm](05-header-footer.md).

#### Alt Bölüm
**Alt bölüm görünürlüğü**, **Alt bölüm marka görünümü** (logolar, slogan, sütunlar, iletişim bilgileri, menü hizalama, telif satırı, yasal metin) ve **Diğer alt bölüm seçenekleri** (adres, çalışma saatleri, sosyal profil URL’si, altbilgi stili, bileşen sütun sayısı, ortak alt bölüm atamaları) ayarlarını içerir. Bkz. [05. Üst Bölüm, Menüler ve Alt Bölüm](05-header-footer.md).

---

### İçerik

#### Sayfalar
Sayfa düzenini, genişlikleri, öne çıkarılan görselleri, WooCommerce mağaza ızgarasını ve 404 sayfasını yönetir:

- **Sayfa yapısı**: **Varsayılan kenar çubuğu konumu** (*Sağ*, *Sol*, *Kenar çubuğu yok*), **İletişim sayfası**, **İçerik üst boşluğu (px)** (`0`–`200`), **İçerik alt boşluğu (px)** (`0`–`300`).
- **Yerleşim genişlikleri**: **Kenar çubuğu genişliği (px)** (`200`–`500`), **Kutulu şablon maksimum genişliği (px)** (`600`–`1600`), **Tam Genişlik şablonu maksimum genişliği (px)** (`900`–`1920`).
- **Öne çıkarılan görsel**: **Sayfa görseli yüksekliği (px)** (`80`–`600`), **Sayfa görseli sığdırma** (*Kapla*, *Sığdır*, *Doldur*), **Sayfa görseli hizalaması** (*Üst*, *Orta*, *Alt*).
- **Öne çıkarılan görsel üzerinde başlık**: **Sayfa başlığını öne çıkarılan görselin içinde ortalanmış göster**, yazı boyutu, arka plan rengi ve opaklığı. WooCommerce etkinken **Mağaza kolon sayısı** (`2`–`6`) ve **Sayfa başına ürün** (`2`–`48`) alanları da burada görünür.
- **404 sayfası**: başlık, açıklama, arama kutusu anahtarı, düğme metni ve görsel.
- **İçerik ve blog düzeni**: **Genel içerik alanı genişliği** (`900`–`1920` px), **Portföy ve katalog sütunları** (`1`–`4`), **Sayfa başına öğe** (`1`–`48`), **Portföy görsel oranı**, **Portföy görsel yerleşimi**, **Galeri sütunları** (`1`–`4`), **Portföy ve galeri aralığı** (`8`–`80` px), **Proje detayının en yüksek genişliği** (`800`–`1920` px).
- Açılır **Düzen** (site düzeni, kenar ve mobil boşluklar, sütun aralığı, tablet/mobil kırılma noktaları) ve **Görsel boyutları** (büyük görsel eşiği ve sonraki yüklemeler için 4 özel boyut yuvası).

#### Blog
Arşiv listesini ve tekil yazıları ayrı ayrı yönetir:

- **Blog listesi**: ilk yazıyı öne çıkarma, tarih ve okuma süresi, masaüstü/tablet/mobil sütun sayıları, liste genişliği, **Listeleme düzeni** (*Izgara* veya *Liste*), kart aralığı, kategoriler, özetler ve özet uzunluğu.
- **Liste görselleri**: **Kart görseli boyutlandırması** (*En-boy oranı*, *Sabit yükseklik*, *Orijinal oranlar*, *Görseli gizle*), en-boy oranı, sabit yükseklik, sığdırma ve hizalama.
- **Tekil yazı düzeni ve ayrıntılar**: yazar bilgileri, önceki/sonraki bağlantıları, **Tekil yazı içerik genişliği (px)** (`360`–`2000`), tarih ve okuma bilgisi, yazar biyografi kutusu, etiketler ve yorumlar.
- **Tekil yazı öne çıkan görseli**: **Tekil yazı görsel genişliği** (*İçerik genişliğiyle eşleştir*, *Bağımsız genişlik*, *Tam ekran genişliği*, *Görseli gizle*), bağımsız genişlik, boyutlandırma, en-boy oranı, yükseklik, sığdırma, hizalama ve açıklama.

#### Sayfa Şablonları
Elementor bölüm şablonları eklemek için **Bölüm Kütüphanesi**, **Kayıtlı şablonlar** ile **Şablon ekle** kısayollarını ve içe aktarılmış başlangıç sayfalarının **Önizle** / **Elementor ile düzenle** bağlantılarını sunar.

#### Gösterim kuralları
Yayımlanmış **Ortak Bloklar** kayıtlarını beş bölgeye (**Üst Bölüm**, **Başlık çubuğu**, **Kenar Çubuğu**, **Alt Bölüm**, **Sayfa şablonu**) ve site bağlamlarına (**Site**, **Sayfalar**, **Yazılar**, **Projeler**, **Ürünler**, **Arşivler**, **Kategoriler**, **Etiketler**, **Yazarlar**, **Ara**, **404 sayfası** ve genel taksonomiler) atar. Her yuva **Varsayılanı kullan**, **Tema varsayılanı**, **Gizle** veya uygun bir yayımlanmış blok kabul eder. Ortak bloklar için **GNN Content** eklentisinin etkin olması gerekir.

---

### Site

#### Genel
- **Görünüm ve davranış**: **Varsayılan mod** (*Koyu* veya *Açık*), **Her ziyaretçinin seçimini hatırla** (üst bölümde tema anahtarı görünürken geçerlidir), **Favicon (site simgesi, 512×512)**.
- **Etkileşimler**: **Çapa bağlantıları için yumuşak kaydırma**, **“Yukarı çık” butonunu göster**, **Bloklar kaydırınca belirsin**.
- **Hero slider**: **Otomatik oynat**, **Otomatik oynatma aralığı (saniye)** (`2`–`30`), **Tam yükseklikte slider**, **Slider kaynağı** (*GNN Slider* veya *Slider Revolution*), **Slider Revolution takma adı**, **Vitrin yerleşimi** (*Ortalanmış*, *Sola hizalı*, *Kompakt bant*, *Tema slayt gösterisi yok*), **Slayt grubu**.
- **Yükleme**: **Üstte yükleme ilerleme çubuğu**, **Tam ekran yükleme katmanı**.
- **Elementor**: **Renk ve yazı tiplerini Elementor ile eşitle** — panel ayarlarını kaydettiğinizde Elementor’un aktif kit renklerini ve yazı tiplerini tek yönlü günceller (kapatıldığında Elementor’un önceki kit değerleri geri yüklenir).
- **Site tasarımı**: aktif hazır tasarım profilini seçer (*Yok*, *GNN Core*, *GNN Advisory*, *GNN Studio*, *GNN Launch* veya *GNN Monograph*).

#### Hazır siteler
**Hazır site** (demo kurulumu ve **Demo paketi yükle**) ve **Sıfırdan başla** seçeneklerini sunar. Bkz. [03. İlk Site ve Hazır Siteler](03-first-site.md).

#### Eklentiler
**Elementor**, **WooCommerce** ve **GNN Lightbox** için kurulum ve etkinleştirme kartlarını içerir. Bkz. [02. Kurulum](02-install.md).

---

### Gelişmiş

#### Özel kod
`unfiltered_html` yetkisine sahip yönetici hesabı gerektirir:

- **Özel CSS**: site genelinde özel CSS.
- **Analitik ve onay**: **Google Analytics 4 kimliği**, **Google Tag Manager kimliği**.
- **JavaScript**: **Özel JavaScript — head** ve **Özel JavaScript — footer**.
- **Doğrulama ve özel işaretleme**: **Ek `<head>` HTML (meta/doğrulama etiketleri)** ve **`<body>` sonrası HTML**.
- **İzleme seçenekleri**: **Analiz kodlarının yüklenmesi** (*Devre dışı*, *Analiz izninden sonra* veya *Tamamen tema dışında yönetiliyor*).

#### Bakım
![Bakım sekmesi](screenshots/04-panel-maintenance.png)

- **Demo paketini dışa aktar**: desteklenen içerik, medya, menü ve görünümü `.zip` olarak indirir.
- **Sistem durumu**: Tema, WordPress ve PHP sürümlerini, sunucu sınırlarını, çoklu site/hata ayıklama durumunu, PHP uzantılarını (`curl`, `dom`, `zip`, `mbstring`) ve **Destek özetini indir** düğmesini gösterir.
- **Bağlantı ve editör kontrolleri**: **Kontrol et** düğmesi **Site yanıtı**, **REST API**, **Medya yazma testi** ve **Ortak blok önizlemesi** testlerini çalıştırır.
- **Bakım ve uyumluluk**: **Ayarları uygula** öncesinde **Değişiklikleri inceledim.** onayını gerektirir. Ziyaretçi bakım modu ve mesajı, emoji betiği kaldırma, oEmbed bağlantıları kaldırma, ön yüz jQuery Migrate kaldırma, Heartbeat API yavaşlatma (60 sn), WooCommerce dosya kapsamı, tema fontu önden yükleme ve üçüncü taraf eklenti uyumluluğu seçeneklerini içerir.
- **Ayar yedeği**: **Ayar yedeği oluştur** en fazla 10 yerel tema ayarı yedeği saklar (içerik ve medyayı kapsamaz). **Geri yükle** ile önceki ayarlara dönülebilir.
- **WordPress’i sıfırla**: onaylı **Wipe** işlemi tüm site içeriğini, siparişleri, yüklenen medyayı, diğer kullanıcı hesaplarını ve eklenti ayarlarını kalıcı olarak siler; yönetici hesabınızı ve tema/eklenti dosyalarını korur (eklentiler devre dışı bırakılır).

#### Gelişmiş
- **Aramadan hariç tut**: **Sayfalar**, **Yazılar**, **Projeler** veya **Ürünler** kayıtlarını site içi aramadan hariç tutar.
- **Ayarları dışa aktar**: **Taşınabilir tasarım profili (site kimliği veya kod içermez)** veya **Site ayarları (özel yapılandırmayı içerir)** olarak JSON indirir (**JSON’a Aktar**).
- **Ayarları içe aktar**: GNN ayar `.json` dosyası yükleyip (en fazla 1 MB) onaylamadan önce **İçe aktarmayı önizle** ile kontrol edin.
- **Ayarları sıfırla**: **Varsayılana sıfırla** panel ayarlarını, vurgu rengini, varsayılan modu ve alt bilgi yasal metnini sıfırlar; site simgesi ve güncelleme tercihleri korunur.
- **Elementor şablonları** (Elementor etkinken): **Elementor şablonlarını yenile** değiştirilmemiş GNN kayıtlı şablonlarını günceller, düzenlediklerinizi korur.
- **Tema güncellemeleri (GitHub)**: **Yeni sürümler için GitHub’u kontrol et** seçeneğini açıp kapatır.
