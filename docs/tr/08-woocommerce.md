# 8. WooCommerce

GNN; **WooCommerce** mağaza ızgaralarını, ürün kartlarını, tekil ürün galerilerini, Sepet, Ödeme ve Hesabım sayfalarını hem Koyu hem Açık modda şekillendirir.

## WooCommerce Kurulumu

1. **GNN → Tema Ayarları → Eklentiler** sekmesinde **WooCommerce** kartından **Kur**, ardından **Etkinleştir** düğmesine tıklayın (veya **Eklentiler → Yeni Ekle** ekranından kurun).
2. Temel mağaza sayfalarının (**Mağaza**, **Sepet**, **Ödeme**, **Hesabım**) yayımlanması için WooCommerce kurulumunu tamamlayın.

## GNN Tema Panelinde Mağaza Ayarları

WooCommerce etkinken **GNN → Tema Ayarları** içinde mağaza denetimleri görünür:

![WooCommerce mağaza ayarları](screenshots/08-woocommerce-settings.png)

### 1. Mağaza Sütunları ve Ürün Sayısı

**GNN → Tema Ayarları → Sayfalar** sekmesini açın:

- **Mağaza kolon sayısı**: masaüstünde `2`–`6` sütun. `5` veya `6` sütunlu ızgaralar tablet ve mobil ekranlarda otomatik olarak daralır.
- **Sayfa başına ürün**: arşiv sayfası başına `2`–`48` ürün.

### 2. Üst Bölüm Sepeti, Arama Kapsamı ve Mağaza Yapısı

**GNN → Tema Ayarları → Üst Bölüm** sekmesini açın:

- **Düzen → Yapı → Mağaza**: üst satırda arama alanı ve altta menü bulunan iki satırlı mağaza üst bölümü.
- **Öğeler → Sepet**: ürün eklendikçe otomatik güncellenen ürün sayısı rozetiyle sepet bağlantısını gösterir. **Öğeler** listesinde **Masaüstü** ve **Mobil** görünürlüğü ile sırasını yönetin.
- **Öğeler → Ara**: **Arama modu** (*Bağlantı*, *Katman* veya *Alan*) ve **Arama kapsamı** (*Tüm site* veya *Ürünler*) seçeneklerini belirleyin.
- **Mobil → Mobil alt çubuk**: WooCommerce etkinken varsayılan alt çubuk dördüncü yuvada **Sepet** gösterir; dilerseniz **Mobil işlemler** altından **Sepet** ekleyebilirsiniz.

### 3. Dosya Kapsamı

**GNN → Tema Ayarları → Bakım → Bakım ve uyumluluk** altında **WooCommerce dosyalarını yalnızca gereken sayfalarda yükle** seçeneğini açarak WooCommerce stil ve betiklerinin yalnızca mağaza sayfalarında ve mağaza blokları, kısa kodları veya ürün bileşenleri içeren sayfalarda yüklenmesini sağlayabilirsiniz.

---

## Tekil Ürün, Sepet, Ödeme ve Hesabım

![Mağaza ızgarası](screenshots/08-woocommerce-shop.png)

- **Tekil ürün sayfaları**: WooCommerce galeri yakınlaştırma, lightbox ve kaydırıcı özelliklerini destekler; görsel genişlikleri küçük resimler için `640` px, tekil ürün görselleri için `960` px’tir; ilgili ürünler 4 sütunlu ızgarada (4 ürün) gösterilir.
- **Sepet, Ödeme ve Hesabım**: eklenti uyumluluğu için WooCommerce’in standart şablonlarını korur ve sayfa kenar çubuklarını otomatik gizler.

---

## Elementor’da WooCommerce Ürünlerini Gösterme

Herhangi bir sayfaya mağaza ızgarası eklemek için Elementor Free’de (**Genel** kategorisi altında) **GNN Ürünler** bileşenini kullanın:

- **Mağaza koleksiyonu**: **Ürünler** (fiyat ve *Sepete ekle* düğmeli ürün kartları) veya **Ürün kategorileri** (ürün sayılarıyla kategori kartları).
- **Kategori veya slider grubu**: belirli bir WooCommerce ürün kategorisine göre filtreleyin veya **Tüm kategoriler** seçin.
- **Varsayılan sütun**: `0` (**Mağaza kolon sayısı** ayarını kullanır) veya `1`–`4`.
- **Sayfa başına öğe**: `1`–`24` (varsayılan `12`).

> **WooCommerce ve GNN Ürün Kataloğu farkı:** Fiyat, sepet ve ödeme için **WooCommerce → Ürünler** ve **GNN Ürünler** bileşenini kullanın. E-ticaret dışı ürün tanıtım kataloğu için **GNN → Ürünler** (**GNN Content** eklentisini gerektirir) ve **GNN Ürün Kataloğu** bileşenini kullanın.
