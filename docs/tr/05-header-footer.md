# 5. Üst Bölüm, Menüler ve Alt Bölüm

Üst bölümü, gezinme menülerini, mega menüleri, mobil alt çubuğu ve alt bölümü **GNN → Tema Ayarları** ve **Görünüm → Menüler** ekranlarından yapılandırabilirsiniz.

## Üst Bölüm Yapılandırması

**GNN → Tema Ayarları → Üst Bölüm** sekmesini açın.

![Üst Bölüm ayarları](screenshots/05-header-settings.png)

### 1. Canlı Önizleme

**Canlı önizleme** kartı siz ayarlar arasında kaydırırken en üstte sabit kalır. Yapıyı, yüzeyi, şekli, yüksekliği, üst çubuğu, etkin öğeleri ve mobil alt çubuğu görmek için **Masaüstü** ve **Mobil** arasında geçiş yapın.

### 2. Düzen

- **Yapı**: Görsel düzen kartları (ve *Varsayılan*):
  - **Klasik** — logo, menü ve düğmeler tek satırda.
  - **Ortalanmış** — logo ortada, menü iki yanda.
  - **İki satırlı** — menü ikinci satırda.
  - **Mağaza** — üst satırda arama alanı, menü altta.
- **Yüzey**: **Düz** (dolu arka plan), **Cam** (bulanık ve yarı saydam) veya **Şeffaf** (arka plan yok).
- **Şekil**: **Tam** (kenardan kenara şerit) veya **Yüzen** (çevresinde boşluk olan yuvarlak köşeli şerit).
- **Genişlik**: **Kapsayıcı** (sayfa içeriğiyle aynı hizada) veya **Geniş** (ekranın tamamını kullanır).
- **Menü hizalama**: **Sol**, **Orta** veya **Sağ**.
- **Ana satır yüksekliği**: `48`–`160` px (varsayılan `64` px).
- **Kaydırma davranışı**: **Sabit** (sayfayla birlikte kayar), **Yapışkan** (üstte kalır), **Kaydırırken gizle** (aşağı inerken gizlenir, yukarı çıkınca görünür) veya **Kaydırırken küçült** (kısalır).
- **İlk bölümün üzerine bindir**: **Açık**, **Kapalı** veya varsayılan. Üst bölümü yalnızca ilk bölüm bir hero olduğunda sayfanın üzerine bindirir.
- **Üzerine bindirme logosu**: Sayfa kaydırılmadan önce hero üzerinde gösterilen isteğe bağlı logo.
- **Mobil kırılma noktası**: `600`–`1280` px (varsayılan `900` px). Ekran bu genişliğin altındaysa mobil menü kullanılır.
- **Menü taşması**: **Diğer menüsü** (fazla bağlantılar *Diğer* altına geçer) veya **Mobil menü** (mobil menü kullanılır).

### 3. Öğeler

Üst bölüm öğelerini tek bir sıralanabilir listeden yönetin: **İletişim**, **Dil**, **Düğme**, **Ara**, **Tema anahtarı** ve **Sepet** (WooCommerce etkinken görünür).

- Her öğeyi açıp kapatın, **Masaüstü** ve **Mobil** görünürlüğünü ayrı seçin ve yukarı/aşağı oklarla sırasını değiştirin.
- **Düğme**: **Düğme etiketi** ve **Düğme URL’si** alanlarını doldurun.
- **Ara**:
  - **Arama modu**: **Bağlantı** (arama sayfasını açan simge), **Katman** (sayfanın üstünde arama kutusu) veya **Alan** (üst bölüm içinde arama kutusu).
  - **Arama kapsamı** (WooCommerce etkinken): **Tüm site** veya **Ürünler**.
- **Tema anahtarı**: Koyu/açık mod düğmesini açıp kapatır. Kapatıldığında site **Genel** altındaki **Varsayılan mod** değerine kilitlenir.
- **Dil**: Desteklenen bir çok dillilik eklentisi etkinken dil seçiciyi gösterir.

### 4. Menüler

**Birincil menü**, **Mobil menü**, **Üst bölüm sol** ve **Üst bölüm sağ** konumlarına hangi menülerin atandığını gösterir. **Ortalanmış** yapı seçiliyken yan menülerin mi kullanıldığını yoksa **Birincil menü** öğelerinin mi iki yana bölündüğünü bildirir. Menü düzenlemek için **Görünüm > Menüler’i aç** düğmesine tıklayın.

### 5. Logo

Açık ve koyu mod logoları ile isteğe bağlı `2×` retina sürümlerini yükleyin:

- **Açık mod (1×)**, **Açık mod (2×)**
- **Koyu mod (1×)**, **Koyu mod (2×)**
- **Masaüstü en fazla yükseklik** (`12`–`200` px) ve **Mobil en fazla yükseklik** (`12`–`200` px)

### 6. Üst Çubuk

- **Üst çubuğu etkinleştir**: üst bölümün üzerindeki duyuru çubuğunu açar.
- **Duyuru metni**, **Arka plan rengi**, **Metin rengi**, **Mobilde göster** (*Göster* / *Gizle*), **Üst çubuk telefonu** ve **Üst çubuk e-postası** (boş bırakıldığında aşağıdaki iletişim bilgilerini kullanır).
- **Firma adı**, **İletişim telefonu** ve **İletişim e-postası**.

### 7. Renkler

Üst bölüm renklerini **Koyu** ve **Açık** mod için ayrı ayrı belirleyin: **Arka plan**, **Metin** ve **Vurgu**. Tasarım varsayılanını kullanmak için boş bırakın.

### 8. Mobil

- **Mobil alt çubuk**: `600` px genişliğe kadar olan ekranlarda altta sabit hızlı erişim çubuğu gösterir.
- **Mobil işlemler**: görünüm sırasına göre en fazla 6 işlem seçin (*Ana Sayfa*, *Ara*, *İletişim*, *Telefon*, *E-posta*, *Özel bağlantı*, *Sepet*, *Tema*). Varsayılan 4 öğeli çubuk için boş bırakın.

### 9. Gelişmiş

- **Site üst bölümü**, **Arşiv üst bölümü** ve **Tekil yazı üst bölümü**: **Varsayılanı kullan**, **Tema üst bölümü**, **Üst bölümü gizle** veya yayımlanmış bir ortak blok seçin. Ortak üst bölüm seçildiğinde yukarıdaki düzen, satır ve öğe ayarları uygulanmaz; menüyü ortak üst bölüm içine yerleştirmek için `[gnn_header_menu]` kısa kodunu kullanın.
- **Marka noktası**: logo görseli seçilmediğinde site başlığının ardından nokta gösterir.

---

## Gezinme Menüleri ve Mega Menü

Menü oluşturmak ve atamak için **Görünüm → Menüler** sayfasını kullanın.

### Menü Konumları

- **Birincil Menü** — ana masaüstü gezinme menüsü.
- **Mobil Menü** — mobil menü (atanmazsa **Birincil Menü** kullanılır).
- **Üst Bölüm Sol (ortalı düzen)** ve **Üst Bölüm Sağ (ortalı düzen)** — **Ortalanmış** yapı için isteğe bağlı sol/sağ menüler.
- **Footer Kolonu 1** – **Footer Kolonu 4** — alt bölüm menü sütunları.

### Mega Menü ve Rozetler

GNN alanlarını görmek için **Görünüm → Menüler** ekranında herhangi bir menü öğesini açın:

![Mega menü ayarları](screenshots/05-mega-menu.png)

1. **Menü düzeni**:
   - **Standart menü öğesi** — normal açılır menü.
   - **Mega menü üst öğesi (en üst düzey)** — alt menüyü çok sütunlu mega menüye dönüştürür (ikinci düzey öğeler sütun başlığı, üçüncü düzey öğeler sütun bağlantısı olur).
   - **Öne çıkan kart (ikinci düzey)** — mega menü içindeki ikinci düzey öğeyi tanıtım kartı olarak gösterir. Üst başlık için *Başlık Özniteliği*, kart metni için *Açıklama*, isteğe bağlı görsel için **Kart görseli seç** / **Görseli kaldır** düğmelerini kullanın.
2. **Rozet (ör. Yeni, Popüler, İndirim)**: menü etiketinin yanında küçük bir rozet gösterir.

---

## Alt Bölüm Yapılandırması

**GNN → Tema Ayarları → Alt Bölüm** sekmesini açın.

![Alt Bölüm ayarları](screenshots/05-footer-settings.png)

- **Alt bölüm görünürlüğü**:
  - **Ortak alt bölümü göster**: atanmış ortak alt bölüm bloğunu gösterir.
  - **Tema alt bölümünü ortak blokla göster**: varsayılan olarak kapalıdır (ortak alt bölüm, tema alt bölümünün yerini alır). İkisini birlikte göstermek için açın.
- **Alt bölüm marka görünümü**:
  - **Alt bölüm logosunu göster** ve **Alt bölüm markası** (*Metin (site başlığı)*, *Görsel logo*, *Görsel + metin* veya *Gizle*).
  - **Alt bölüm logosu — açık mod (1× / 2× retina)**, **Alt bölüm logosu — koyu mod (1× / 2× retina)** ve **Alt bölüm logosu en fazla yükseklik (px)** (`12`–`200` px, varsayılan `40` px).
  - **Alt bölüm sloganını göster** ve **Alt bölüm sloganı** (boş bırakıldığında site sloganı kullanılır).
  - **Alt bölüm sütunlarını göster**, **Alt bölüm iletişim bilgilerini göster**, **Alt bölüm menü hizalama** (*Sol*, *Orta*, *Sağ*).
  - **Telif satırını göster** ve **Footer telif satırı** (`%year%` ve `%site%` destekler).
  - **Yasal metni göster** ve **Footer yasal metni** (sağ altta görünür).
- **Diğer alt bölüm seçenekleri**:
  - **Adres**, **Çalışma saatleri**, **Sosyal profil URL’si**
  - **Altbilgi stili** (*Mevcut yerleşim*, *Kompakt*, *Dengeli sütunlar* veya *Ortalanmış*)
  - **Altbilgi bileşen sütunları** (`1`–`4`, **Görünüm → Bileşenler → Footer Kolonu 1–4** veya alt bölüm menülerinden beslenir)
  - **Yeniden kullanılabilir altbilgi**, **Arşiv altbilgi tercihi** ve **Tekil yazı altbilgi tercihi**.

---

## Üst veya Alt Bölümü Ortak Bloklarla Değiştirme

Ortak bloklar için **GNN Content** eklentisinin etkin olması gerekir.

1. **GNN → Ortak Bloklar** ekranına gidin ve **Yeniden kullanılabilir blok ekle** düğmesine tıklayın.
2. Sağdaki **Blok türü** alanından **Üst Bölüm** veya **Alt Bölüm** (ya da **Genel**) seçin.
3. Bloğu Elementor Free veya blok düzenleyici ile oluşturup yayımlayın.
4. **Üst Bölüm → Gelişmiş** (veya **Alt Bölüm → Diğer alt bölüm seçenekleri**) altından, bağlam bazında **GNN → Tema Ayarları → Gösterim kuralları** sekmesinden ya da tekil sayfalarda **Site yerleşimi istisnaları** kutusundan atayın.
