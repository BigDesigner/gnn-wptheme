# 3. İlk Site ve Hazır Siteler

GNN temasını etkinleştirdikten sonra kurulum adımlarını izlemek için **GNN → Tema Ayarları → Başlangıç** sekmesini açın veya doğrudan **GNN → Tema Ayarları → Hazır siteler** sekmesine gidin.

![Hazır siteler](screenshots/03-setup-wizard.png)

**Hazır siteler** iki başlangıç yolu sunar:

- **Hazır site** — yerleşik beş Elementor Free tasarımından birini kurun veya `.zip` demo paketi yükleyin.
- **Sıfırdan başla** — örnek içerik eklemeden üst bölüm, alt bölüm, yazı tipleri ve vurgu rengini belirleyin.

---

## Seçenek A: Sıfırdan Başla

Kendi içeriğiniz hazırsa veya sayfaları kendiniz oluşturmak istiyorsanız **Sıfırdan başla** yolunu seçin:

1. **GNN → Tema Ayarları → Hazır siteler** sekmesini açın ve **Sıfırdan başla** seçeneğine tıklayın.
2. Şu ayarları seçin:
   - **Üstbilgi stili** (*Mevcut yerleşim*, *Klasik*, *Ortalanmış*, *İki satırlı*, *Şeffaf*, *Sade*, *Mağaza* veya *Yüzen*)
   - **Altbilgi stili** (*Mevcut yerleşim*, *Kompakt*, *Dengeli sütunlar* veya *Ortalanmış*)
   - **Yerel gövde yazı tipi** (*Manrope*, *Space Grotesk*, *Sistem yazı tipleri* veya *Yüklenen yerel yazı tipi*)
   - **Yerel başlık yazı tipi** (*Space Grotesk*, *Manrope*, *Sistem yazı tipleri* veya *Yüklenen yerel yazı tipi*)
   - **Vurgu rengi** (hex renk kodu, varsayılan `#34d399`)
3. **Uygula** düğmesine tıklayın. Örnek içerik eklenmez; mevcut sayfalar, yazılar ve menüler korunur.

---

## Seçenek B: Hazır Site Kurma

Yerleşik beş Elementor Free tasarımından birini kurmak için **Hazır site** seçeneğine tıklayın. Beş tasarımın tamamı **Elementor** (3.6 veya üstü) gerektirir.

![Hazır tasarımlar](screenshots/03-ready-made-sites.png)

| Tasarım | Kullanım alanı | Kurulan sayfalar ve örnek içerikler |
|---|---|---|
| **GNN Core** | Şirketler ve stüdyolar | *Ana Sayfa*, *Hakkımızda*, *Hizmetler*, *İşler*, *Haberler*, *İletişim*, 3 portföy projesi, 3 blog yazısı |
| **GNN Advisory** | Danışmanlık firmaları, profesyonel hizmetler ve büyüyen şirketler | *Ana Sayfa*, *Hakkımızda*, *Hizmetler*, *Vaka çalışmaları*, *Kariyer*, *İçgörüler*, *İletişim*, 4 portföy projesi, 3 blog yazısı |
| **GNN Studio** | Yaratıcı stüdyolar, ajanslar ve serbest çalışanlar | *Ana Sayfa*, *İşler*, *Hizmetler*, *Stüdyo*, *Günlük*, *İletişim*, 6 portföy projesi, 3 blog yazısı |
| **GNN Launch** | Ürünler, lansmanlar ve kişisel markalar | Çapa bağlantılı bölümlerden oluşan tek *Ana Sayfa* (*Genel Bakış*, *Özellikler*, *Galeri*, *Hikaye*, *Fiyatlandırma*, *SSS*, *İletişim*) |
| **GNN Monograph** | Mimarlık ofisleri, iç mekân stüdyoları ve yapı ekipleri | *Ana Sayfa*, *Stüdyo*, *Hizmetler*, *Projeler*, *Galeri*, *İletişim*, blog sayfası, galerili 3 proje, 1 albüm, 3 slayt, 3 blog yazısı, ortak alt bölüm |

Hazır sitelerle gelen portföy projeleri, galeri albümleri, slaytlar ve ortak bloklar için **GNN Content** eklentisinin etkin olması gerekir.

### "Demo siteyi yükle" Düğmesine Tıklamadan Önce

**Elementor** eklentisinin kurulu ve etkin olduğundan emin olun. Etkin değilse **Hazır siteler** ekranının üstündeki eklenti kartından veya **Eklentiler** sekmesinden kurup etkinleştirin.

### "Sil ve uygula" Neleri Kalıcı Olarak Siler?

**Demo siteyi yükle** düğmesine tıkladığınızda tek bir onay penceresi açılır:

> *"Tüm sayfalar, yazılar, projeler, galeriler, slaytlar, menüler, yorumlar, siparişler ve medya dosyaları kalıcı olarak silinecek. Aktif tema, eklentiler ve kullanıcı hesapları korunacak. Seçilen demo kurulacak."*

![Sil ve uygula onayı](screenshots/03-delete-and-apply.png)

- **Kalıcı olarak silinenler (geri alınamaz)**:
  - Tüm sayfalar ve yazılar
  - Tüm portföy projeleri, katalog ürünleri, galeri albümleri, slaytlar ve ortak bloklar
  - Tüm menüler ve yorumlar
  - Tüm WooCommerce ürünleri ve siparişleri
  - Yüklenmiş tüm medya dosyaları
- **Korunanlar**:
  - Aktif tema
  - Aktif eklentiler ve eklenti ayarları
  - Tüm kullanıcı hesapları ve parolalar

> **Uyarı:** **Sil ve uygula** işleminin geri dönüşü yoktur. Ayar yedekleri yalnızca tema ayarlarını saklar; sayfaları, siparişleri veya medyayı geri getirmez. Mevcut bir siteyi değiştirmeden önce tam veritabanı ve dosya yedeği alın.

### Yarım Kalan Kuruluma Devam Etme

Silme ve kurulum kısa adımlar halinde çalışır. Tarayıcı kapanır veya bağlantı kesilirse:

1. Aynı yönetici hesabıyla **GNN → Tema Ayarları → Hazır siteler** sekmesine dönün.
2. **Kuruluma devam et** düğmesine tıklayın. İşlem yeniden silme yapmadan kaldığı yerden devam eder.

---

## Demo Paketi (`.zip`) Dışa Aktarma ve Yükleme

Bir sitenin tasarımını ve desteklenen içeriğini tekli site WordPress kurulumları arasında taşıyabilirsiniz:

- **Dışa aktar**: **GNN → Tema Ayarları → Bakım → Demo paketini dışa aktar** bölümünde **Demo paketini indir** düğmesine tıklayın. ZIP dosyası desteklenen sayfaları, Elementor belgelerini, ortak blokları, projeleri, albümleri, slaytları, yazıları, medyayı, menüleri ve görünüm ayarlarını içerir. Kullanıcı hesapları, yorumlar, siparişler ve entegrasyon anahtarları dahil edilmez.
- **Yükle**: **GNN → Tema Ayarları → Hazır siteler → Hazır site** ekranında **Demo paketi yükle** kartından `.zip` dosyasını yükleyin (sunucu sınırına bağlı olarak en fazla 256 MiB), ardından **Demo siteyi yükle** ve **Sil ve uygula** ile onaylayın.
