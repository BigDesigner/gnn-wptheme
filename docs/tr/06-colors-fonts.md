# 6. Renkler ve Yazı Tipleri

GNN renk değerlerini, düğme stillerini ve tipografiyi sitenin ön yüzü, WordPress blok düzenleyici ve Elementor Free arasında ortak kullanır.

## Renkler ve Düğmeler

**GNN → Tema Ayarları → Renkler ve düğmeler** sekmesini açın.

![Renkler ve düğmeler](screenshots/06-styles-colors.png)

### Koyu ve Açık Mod Paletleri

Her renk bir **Koyu / Açık** çifti olarak ayarlanır:

- **Vurgu**:
  - **Vurgu rengi** (**Koyu** ve **Açık**): ana marka rengi. **Açık** temizlenirse **Koyu** ile aynı olur.
  - **Vurgu üzerindeki metin** (**Koyu** ve **Açık**): vurgu arka planı üzerindeki metin ve ikon rengi. Boş bırakıldığında tema okunabilir kontrast için koyu veya açık metin seçer.
- **Yüzeyler**:
  - **Sayfa arka planı**
  - **Kart / panel arka planı**
  - **Alternatif yüzey arka planı**
- **Metin ve Kenarlıklar**:
  - **Birincil metin**
  - **Soluk metin**
  - **Kenarlıklar / ayırıcılar**

Herhangi bir alanı tema varsayılanına döndürmek için yanındaki **Temizle** düğmesine tıklayın. Üst bölüm ve üst çubuk renkleri **GNN → Tema Ayarları → Üst Bölüm** sekmesinden ayarlanır.

### Buton Stilleri (`.gnn-btn-style-1` – `.gnn-btn-style-6`)

En fazla 6 ortak düğme stili (**Stil 1** – **Stil 6**) tanımlayabilirsiniz:

1. Yuvayı etkinleştirmek ve önizlemeyi görmek için bir ad girin (örneğin `Birincil` veya `Çerçeveli`).
2. **Arka plan**, **Metin** ve **Kenarlık** renklerini seçin.
3. Kartta gösterilen sınıf adını (örneğin `gnn-btn-style-1`) Elementor’daki *CSS Sınıfları* veya blok düzenleyicideki *Ek CSS sınıf(lar)ı* alanına yazın.

### Şekiller ve Boşluklar, Form Alanları ve Global Renkler

- **Şekiller ve boşluklar**:
  - **Kart ve görsel köşe yarıçapı** (`0`–`40` px)
  - **Düğme köşe yarıçapı** (`0`–`999` px; `999` tam yuvarlak düğme oluşturur)
  - **Düğme dikey iç boşluğu** (`8`–`28` px)
  - **Bölüm boşluğu** (`24`–`120` px)
  - **Yüzey gölgesi** (*Yok*, *Yumuşak*, *Belirgin*)
- **Form alanları** (açılır): **Köşe yarıçapı**, **İç boşluk**, **Kenarlık kalınlığı**, **Yazı boyutu** ve **Odak kalınlığı** (`2`–`6` px).
- **Global renkler** (açılır): en fazla 6 adlandırılmış renk (**Renk 1**–**Renk 6**); `--gnn-global-1`–`--gnn-global-6` değişkenlerini ve `.gnn-color-1`–`.gnn-color-6` sınıflarını oluşturur.

---

## Yazı Tipleri

**GNN → Tema Ayarları → Yazı tipleri** sekmesini açın.

![Yazı tipleri ayarları](screenshots/06-typography.png)

### Yerleşik Yerel Yazı Tipleri (Varsayılan)

GNN varsayılan olarak kendi sunucunuzdan değişken WOFF2 yazı tiplerini dış istek yapmadan sunar:

- **Yerel gövde yazı tipi**: `Manrope` (varsayılan), `Space Grotesk`, **Sistem yazı tipleri** veya **Yüklenen yerel yazı tipi**.
- **Yerel başlık yazı tipi**: `Space Grotesk` (varsayılan), `Manrope`, **Sistem yazı tipleri** veya **Yüklenen yerel yazı tipi**.
- **Yerel WOFF2 yazı tipi**: Ortam Kütüphanesi’nden bir `.woff2` dosyası yükleyin veya seçin, ardından **Yüklenen yerel yazı tipi** seçeneğini belirleyin.

### Yazı Tipi Dosyaları, Boyutlar ve Öğe Bazlı Tipografi

- **Yazı tipi dosyaları ve boyutları**: yerel yazı tipi seçimleri ve WOFF2 yükleme alanı.
- **Tipografi** (açılır): `H1`–`H6` veya `P` altında **Masaüstü boyutu**, **Tablet boyutu**, **Mobil boyutu**, **Satır yüksekliği (%)**, **Ağırlık** (`300`–`900` veya *Varsayılanı kullan*), **Harf aralığı (1/100 em)** ve **Metin biçimi** (*Varsayılanı kullan*, *Normal*, *Büyük harf*, *Küçük harf*) ayarlarını yapın. Boyutu `0` bırakmak varsayılan ölçeği korur.

### İsteğe Bağlı Dış Yazı Tipleri ve İkonlar

- **Yazı tipi yükleme → Bunun yerine Google Fonts kullan**:
  - Açıldığında **Öğeye göre yazı tipleri** (`H1`–`H6` ve **Paragraf (gövde metni)**) için seçilen yazı tiplerini ve **Yazı ağırlığı** (`100`–`1000`) değerlerini yükler.
  - Boş bırakılan öğeler yerel yazı tipini kullanmaya devam eder. Seçilen yazı tipleri tek bir istekte birleştirilir.
- **İkonlar → Google Material Symbols’ı yükle**:
  - Açıldığında ikon yazı tipini site genelinde yükler; **İkon stili** (*Çizgili*, *Yuvarlak*, *Keskin* veya *Dolu*) seçilebilir.

> **Gizlilik notu:** **Bunun yerine Google Fonts kullan** ve **Google Material Symbols’ı yükle** kapalıyken (varsayılan) dış yazı tipi sunucularına istek yapılmaz. Bu seçeneklerden biri açıldığında ziyaretçi tarayıcıları yazı tipi dosyalarını dış sunuculardan indirir ve ziyaretçinin IP adresi ile istek başlıkları iletilir. Gerekiyorsa gizlilik bildiriminizi buna göre güncelleyin.
