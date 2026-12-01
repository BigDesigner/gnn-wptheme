# 11. Sıkça Sorulan Sorular (SSS)

### Hazır siteler veya bileşenler için Elementor Pro gerekli mi?
Hayır. Beş hazır sitenin tamamı (**GNN Core**, **GNN Advisory**, **GNN Studio**, **GNN Launch**, **GNN Monograph**), **Bölüm Kütüphanesi**, **Ortak Bloklar** ve 6 GNN Elementor bileşeni **Elementor Free** ile çalışır. Elementor Pro kullanırsanız Theme Builder konumları isteğe bağlı yedek olarak kayıtlıdır.

### "Demo siteyi yükle" ile "Sıfırdan başla" arasındaki fark nedir?
- **Demo siteyi yükle** (**Hazır siteler → Hazır site** altında) tek bir **Sil ve uygula** onayı ister; mevcut tüm sayfaları, yazıları, projeleri, albümleri, slaytları, menüleri, yorumları, siparişleri ve medya dosyalarını kalıcı olarak siler ve seçilen demoyu kurar.
- **Sıfırdan başla** herhangi bir içerik eklemeden veya silmeden yalnızca seçtiğiniz üst bölüm, alt bölüm, yerel yazı tipleri ve vurgu rengini uygular.

### "Ayarları sıfırla" ile "WordPress’i sıfırla (Wipe)" arasındaki fark nedir?
- **GNN → Tema Ayarları → Gelişmiş → Ayarları sıfırla → Varsayılana sıfırla** yalnızca tema paneli ayarlarını, vurgu rengini, varsayılan modu ve alt bilgi yasal metnini sıfırlar. Sayfalar, yazılar, medya, kullanıcılar ve eklentiler korunur.
- **GNN → Tema Ayarları → Bakım → WordPress’i sıfırla → Wipe** tüm site içeriğini, siparişleri, medya dosyalarını, diğer kullanıcı hesaplarını ve eklenti ayarlarını kalıcı olarak siler ve tüm eklentileri devre dışı bırakır. Yalnızca işlemi başlatan yönetici hesabı ve tema/eklenti dosyaları kalır.

### Ayar yedekleri sayfalarımı, yazılarımı veya medyamı yedekler mi?
Hayır. **GNN → Tema Ayarları → Bakım → Ayar yedeği** yalnızca tema ayarlarınızın, marka ayarlarınızın ve site simgenizin son 10 kaydını saklar. Bir kaydı geri yüklemek silinmiş sayfaları, siparişleri veya medyayı geri getirmez. Silme veya yükseltme öncesinde harici veritabanı ve dosya yedeği alın.

### Portföy, Ürünler, Galeri, Slider ve Ortak Bloklar neden GNN Content gerektiriyor?
Projeler, katalog ürünleri, galeri albümleri, slaytlar ve ortak bloklar için **GNN Content** eklentisinin etkin olması gerekir; böylece içeriğiniz tema görünümünden ayrı tutulur ve ileride tema değiştirseniz bile düzenlenebilir kalır.

### GNN Ürünler ile WooCommerce ürünleri arasındaki fark nedir?
- **GNN → Ürünler** ve **GNN Ürün Kataloğu** fiyat veya ödeme olmadan ürün tanıtım kataloğu (ürün kodu, malzeme, ölçüler, galeri) oluşturur.
- **WooCommerce → Ürünler** ve **GNN Ürünler** fiyat, sepet ve ödeme içeren bir online mağaza sunar.

### Sitemi yalnızca Koyu moda (veya yalnızca Açık moda) nasıl kilitlerim?
**GNN → Tema Ayarları → Genel** altında **Varsayılan mod** olarak **Koyu** veya **Açık** seçin, ardından **Üst Bölüm → Öğeler** altında **Tema anahtarı** seçeneğini kapatın. Ziyaretçiler düğme görmeden yalnızca seçtiğiniz modu görür.

### GNN varsayılan olarak dış yazı tipi sunucularına bağlanır mı?
Hayır. GNN varsayılan olarak kendi sunucunuzdan barındırılan `Manrope` ve `Space Grotesk` WOFF2 dosyalarını kullanır ve dış istek yapmaz. Dış yazı tipi istekleri yalnızca **GNN → Tema Ayarları → Yazı tipleri** altında **Bunun yerine Google Fonts kullan** veya **Google Material Symbols’ı yükle** açıldığında yapılır.

### Analitik etiketleri ne zaman yüklenir?
**GNN → Tema Ayarları → Özel kod → İzleme seçenekleri** altında **Analiz kodlarının yüklenmesi** varsayılan olarak **Analiz izninden sonra** değerindedir. GA4 veya GTM kimliği girilse bile WP Consent API (`statistics` kategorisi), `GNNConsent.setAnalyticsConsent(true)` veya `detail: { analytics: true }` ile `gnn:consent` olayı üzerinden onay verilmeden izleme betikleri yüklenmez. İki kimlik birden girilirse GTM önceliklidir. Analitiği başka bir eklenti yönetiyorsa **Tamamen tema dışında yönetiliyor** seçeneğini seçin.

### Bir müşteriye, tasarımcıya veya destek kişisine sınırlı panel erişimi nasıl veririm?
**Kullanıcılar** altından üç isteğe bağlı rolden birini atayın:
- **GNN Client** — atanan genel marka ve iletişim alanlarını düzenler.
- **GNN Designer** — buna ek olarak tasarım ayarlarını ve ortak blokları yönetir.
- **GNN Support** — maskelenmiş tanılama özetini görür ve `gnn-support.json` dosyasını indirebilir.

Özel kod, içe aktarma, demo kurulumu, sıfırlama ve tema güncellemeleri yalnızca yöneticilere açıktır.

### CSS veya PHP özelleştirmelerini güvenli biçimde nasıl yaparım?
CSS düzenlemeleri için **GNN → Tema Ayarları → Özel kod → Özel CSS** alanını kullanın. PHP veya şablon değişiklikleri için `gnn-child.zip` alt temasını kurup etkinleştirin. Ana tema klasöründeki dosyaları doğrudan düzenlemeyin.
