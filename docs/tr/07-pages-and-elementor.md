# 7. Sayfalar, İçerik Kitaplığı ve Elementor Bileşenleri

GNN, WordPress sayfa şablonları ve sayfa bazlı yerleşim istisnalarını ortak içerik türleri ve 6 Elementor Free bileşeniyle birleştirir.

## Sayfa Şablonları ve Görüntü Seçenekleri

WordPress’te herhangi bir sayfayı düzenlerken Elementor Pro olmadan sayfa şablonu seçebilir ve yerleşim ayarlarını değiştirebilirsiniz.

![Sayfa görüntü seçenekleri](screenshots/07-page-display-options.png)

### Sayfa Şablonları (Sayfa Öznitelikleri → Şablon)

- **Varsayılan şablon** — kenar çubuğu olmayan tam genişlikte içerik kapsayıcısı.
- **Kutulu (maks 1200px)** — **GNN → Tema Ayarları → Sayfalar** altındaki **Kutulu şablon maksimum genişliği (px)** ayarıyla sınırlanan ortalı sütun.
- **Sağ Kenar Çubuğu** — solda ana içerik, sağda **Kenar Çubuğu** bileşen alanı.
- **Sol Kenar Çubuğu** — solda **Kenar Çubuğu** bileşen alanı, sağda ana içerik.
- **Boş Tuval (başlık/altbilgi yok)** — üst bölüm ve alt bölüm olmadan yalnızca sayfa içeriğini gösterir.
- **Tasarım Profili Vitrini** / **Mimarlık Vitrini** — başlangıç sayfaları için tuval şablonları.

### GNN Görüntü Seçenekleri (Sayfalar ve Yazılar)

- **Sayfa başlığını gizle**: içeriğin üstündeki sayfa veya yazı başlığını gizler (Elementor’daki **Sayfa Ayarları → Başlığı Gizle** ile eşzamanlı çalışır).
- **İçerik yolunu gizle (Ana Sayfa / …)**: içerik yolunu gizler (Elementor’da **Sayfa Ayarları → GNN Tema → Breadcrumb’ı Gizle** altından da ayarlanabilir).
- **Öne çıkarılan görsel üzerinde başlık**: *Tema varsayılanı*, *Bu sayfa için etkinleştir* veya *Bu sayfa için devre dışı bırak*. Öne çıkarılan görselli sayfalarda etkin olduğunda başlık görselin üzerinde ortalanır.

### Site Yerleşimi İstisnaları

Sayfalar, yazılar, projeler ve katalog ürünlerinin düzenleyici kenar çubuğunda yer alır:

- **Üst Bölüm**, **Alt Bölüm**, **Başlık çubuğu**, **Kenar Çubuğu** ve **Sayfa şablonu** bölgelerini geçersiz kılın (*Varsayılanı kullan*, *Tema varsayılanı*, *Gizle* veya yayımlanmış bir ortak blok).
- İlgili kayıt için üstbilgi stili, üst bölüm yüzeyi, ilk bölümün üzerine bindirme, vitrin yerleşimi, slayt grubu ve içerik üst/alt boşluklarını geçersiz kılın.
- Tekil yazılarda tekil yazı içerik genişliğini ve öne çıkarılan görselin düzen, genişlik, boyutlandırma, oran, yükseklik, sığdırma ve hizalama ayarlarını geçersiz kılabilirsiniz.

---

## İçerik Kitaplığı (GNN Menüsü Altında)

Portföy projeleri, katalog ürünleri, galeri albümleri, slaytlar ve ortak bloklar için **GNN Content** eklentisinin etkin olması gerekir. Her kaydı WordPress yan menüsündeki **GNN** altında bir kez yönetip istediğiniz yerde gösterebilirsiniz:

1. **GNN → Portföy** ve **Proje kategorileri**:
   - Başlık, düzenleyici içeriği (blok düzenleyici veya Elementor), özet, öne çıkarılan görsel, **Galeri görselleri**, **Proje konumu**, **Proje yılı** ve **Müşteri veya proje bağlamı** alanlarını destekler.
   - Portföy ızgaralarında yalnızca yayımlanmış ve parola koruması olmayan projeler görünür.
2. **GNN → Ürünler** ve **Ürün kategorileri**:
   - Fiyat ve ödeme olmadan kullanılan bağımsız ürün kataloğu.
   - Başlık, içerik, özet, öne çıkarılan görsel, **Galeri görselleri**, **Ürün kodu**, **Malzeme** ve **Ölçüler** alanlarını destekler.
3. **GNN → Galeri**:
   - Bağımsız fotoğraf albümleri. Ortam Kütüphanesi görsellerini seçip sıralamak için **Galeri görsellerini seç ve sırala** düğmesini kullanın (bir görseli albümden çıkarmak Ortam Kütüphanesi’nden silmez).
4. **GNN → Slider** ve **Slayt grupları**:
   - Başlık (başlığı boş olan slaytlar gizlenir), **Arka plan görseli (1×)** (Öne Çıkan Görsel), isteğe bağlı **Arka plan görseli (2× retina)**, **Üst başlık**, **Metin**, **Düğme etiketi**, **Düğme URL’si** ve **Görsel sığdırma** alanlarını destekler. Sıralamayı *Sayfa Öznitelikleri → Sıra* alanından belirleyin.
5. **GNN → Ortak Bloklar**:
   - Elementor Free veya blok düzenleyici ile oluşturulan ortak yerleşimler. Bloğun **GNN → Tema Ayarları → Gösterim kuralları** altındaki ilgili listelerde görünmesi için **Blok türü** (*Genel*, *Üst Bölüm*, *Başlık çubuğu*, *Kenar Çubuğu*, *Alt Bölüm* veya *Sayfa şablonu*) seçin. Blokları **GNN Ortak Blok** bileşeni veya `[gnn_block id="123"]` kısa koduyla da yerleştirebilirsiniz.

---

## GNN Elementor Bileşenleri

**Elementor** etkinken GNN, **Genel** kategorisi altına 6 bileşen ekler. Altı bileşenin tamamı **Elementor Free** ile çalışır.

![GNN Elementor bileşenleri](screenshots/07-elementor-widgets.png)

### 1. GNN Portföy

**GNN → Portföy** altındaki projeleri kategori satırı, konum/yıl, kategori filtreleme ve sayfalamayla kartlar halinde listeler.

- **Merkezi içerik kaynağı**: **Varsayılan sütun** (`0`–`4`; `0` panel ayarını kullanır), **Sayfa başına öğe** (`0`–`48`), **Kategori veya slider grubu**, **Filtre görünümü** (*Bağlantılar* veya *Açılır liste*), **Kategori filtrelerini göster**.
- **Proje seçimi**: **Sıralama ölçütü**, **Sıralama**, **Hariç tutulan proje kimlikleri** ve **İlgili projeler** (tekil proje sayfasında aynı kategorideki diğer projeleri gösterir).
- **Stil sekmesi**: duyarlı **Sütunlar**, **Aralık**, **Görsel oranı**, **Görsel sığdırma**, **Köşe yarıçapı**, **Başlık rengi** ve tipografi.

### 2. GNN Ürün Kataloğu

**GNN → Ürünler** altındaki kayıtları kategori etiketi, **Ürün kodu** ve ürün sayfası bağlantısıyla listeler.

- **Merkezi içerik kaynağı**: **Varsayılan sütun** (`0`–`4`), **Sayfa başına öğe** (`0`–`48`), **Ürün kategorisi**, **Filtre görünümü**, **Kategori filtrelerini göster**.
- **Ürün seçimi**: **Sıralama ölçütü**, **Sıralama**, **Hariç tutulan ürün kimlikleri** ve **İlgili ürünler**.
- **Stil sekmesi**: duyarlı **Sütunlar**, **Aralık**, **Görsel oranı**, **Görsel sığdırma**, **Köşe yarıçapı**, **Başlık rengi** ve tipografi.

### 3. GNN Galeri

Medya koleksiyonlarınızdan duyarlı bir görsel ızgarası oluşturur. **GNN Lightbox** etkinse görsele tıklandığında büyütülerek açılır.

- **Merkezi içerik kaynağı**: **Varsayılan sütun** (`0`–`4`), **Sayfa başına öğe** (`0`–`48`), **Kategori veya slider grubu**, **Galeri kaynağı** (*Proje kategorisi*, *Tek proje*, *Tek ürün* veya *Bağımsız albüm*) ve **Proje, ürün veya albüm**.
- **Stil sekmesi**: duyarlı **Sütunlar**, **Aralık**, **Görsel oranı**, **Görsel sığdırma** ve **Köşe yarıçapı**.

### 4. GNN Ürünler

Canlı **WooCommerce** ürünlerini veya ürün kategorilerini listeler (WooCommerce gerektirir).

- **Merkezi içerik kaynağı**: **Varsayılan sütun** (`0`–`4`; `0` **Mağaza kolon sayısı** ayarını kullanır), **Sayfa başına öğe** (`1`–`24`, varsayılan `12`), **Kategori veya slider grubu** ve **Mağaza koleksiyonu** (*Ürünler* veya *Ürün kategorileri*).

### 5. GNN Slider

**GNN → Slider** slaytlarını klavye gezinmesi ve otomatik oynatma duraklatma denetimiyle herhangi bir Elementor sayfasına yerleştirir.

- **Merkezi içerik kaynağı**: **Sayfa başına öğe** (`0`–`48`; `0` gruptaki tüm yayımlanmış slaytları gösterir) ve **Kategori veya slider grubu**.

### 6. GNN Ortak Blok

Yayımlanmış bir **Ortak Blok** kaydını Elementor sayfasına yerleştirir. Bloğu düzenlediğinizde kullanıldığı tüm sayfalar güncellenir.

- **Ortak blok**: yayımlanmış bir bloğu başlığıyla seçin veya açılır listenin yerine geçecek **Diğer blok kimliği** girin. Taslaklar, parola korumalı bloklar ve döngüsel referanslar otomatik atlanır.
