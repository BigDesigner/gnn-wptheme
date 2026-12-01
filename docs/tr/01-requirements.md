# 1. Gereksinimler

GNN temasını kurmadan önce WordPress sitenizin ve sunucunuzun aşağıdaki gereksinimleri karşıladığını kontrol edin.

## Yazılım Sürümleri

| Bileşen | Gereksinim | Notlar |
|---|---|---|
| **WordPress** | **6.0** veya üstü (**7.1** sürümüne kadar test edildi) | Demo paketi içe/dışa aktarma ve **WordPress’i sıfırla** işlemleri için tekli site WordPress kurulumu gerekir. |
| **PHP** | **7.4** veya üstü | PHP 7.4 en düşük uyumluluk sınırıdır. Canlı sitelerde desteklenen güncel bir PHP 8.x sürümü kullanın. |
| **Elementor** | **3.6** veya üstü (ücretsiz Elementor) | Hazır siteler, sayfa şablonları ve GNN Elementor bileşenleri için gereklidir. Elementor Pro gerekmez. |
| **WooCommerce** | İsteğe bağlı | Yalnızca online mağaza özellikleri ve **GNN Ürünler** bileşeni için gereklidir. WordPress sürümünüzle uyumlu güncel kararlı sürümü kullanın. |

## PHP Uzantıları ve Sunucu Sınırları

Sunucu değerlerinizi **GNN → Tema Ayarları → Bakım → Sistem durumu** tablosundan kontrol edebilirsiniz.

![Sistem durumu](screenshots/01-system-status.png)

**Sistem durumu** şu dört PHP uzantısını denetler:

- `curl` — uzak bağlantı kontrolleri ve isteğe bağlı güncelleme denetimi için kullanılır.
- `dom` — HTML/XML belge işleme için kullanılır.
- `zip` (`ZipArchive`) — demo paketi ZIP dosyasını dışa aktarmak veya yüklemek için gereklidir.
- `mbstring` — çok baytlı metin ve okuma süresi hesaplamaları için kullanılır.

### Önerilen Sunucu Sınırları

- **Bellek sınırı**: `128M` veya üzeri (Elementor ve WooCommerce birlikte kullanılıyorsa `256M`).
- **Süre sınırı**: `60` saniye veya üzeri. Demo kurulumu ve site sıfırlama kısa, kaldığı yerden devam edebilen adımlarla çalışır.
- **Yükleme sınırı**: Tema, eklenti ve demo paketi yüklemeleri için en az `32M` (demo paketleri sunucu yükleme sınırına bağlı olarak toplam `256 MiB` boyutuna kadar desteklenir).

## Yardımcı ve İsteğe Bağlı Eklentiler

Bu eklentilerin hiçbiri tema ZIP dosyasına gömülü değildir ve izniniz olmadan kurulmaz:

- **Elementor** — hazır siteler için gerekli görsel sayfa düzenleyici. **GNN → Tema Ayarları → Eklentiler** sekmesinden kurulabilir.
- **WooCommerce** — mağaza, sepet, ödeme ve hesap sayfalarını ekler. **GNN → Tema Ayarları → Eklentiler** sekmesinden kurulabilir.
- **GNN Lightbox** — galeri görsellerini büyüterek açar. **GNN → Tema Ayarları → Eklentiler** sekmesinden kurulabilir.
- **GNN Content** — portföy projeleri, katalog ürünleri, galeri albümleri, slaytlar ve ortak bloklar için gereken yardımcı eklenti.
- **Slider Revolution** — ayrı satın alınan isteğe bağlı üçüncü taraf slider eklentisi.
- Desteklenen form, çok dillilik ve SEO eklentileri ayrıca kurulduğunda temayla uyumlu çalışır.
