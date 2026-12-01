# 10. Sorun Giderme

GNN’de sık karşılaşılan sorunlar, yerleşik tanılama araçları ve kurtarma adımları.

## 1. Bağlantı ve Editör Kontrollerini Çalıştırın

**GNN → Tema Ayarları → Bakım** sekmesini açın:

![Bağlantı ve editör kontrolleri](screenshots/10-troubleshooting-checks.png)

1. **Sistem durumu** tablosunda `curl`, `dom`, `zip` ve `mbstring` uzantılarının **Kullanılabilir** olduğunu doğrulayın; **Bellek sınırı**, **Süre sınırı** ve **Yükleme sınırı** değerlerini kontrol edin.
2. **Bağlantı ve editör kontrolleri** altında **Kontrol et** düğmesine tıklayın:
   - **Site yanıtı** — ana sayfanın geçerli bir HTTP yanıtı döndürdüğünü kontrol eder.
   - **REST API** — WordPress REST API’sinin yanıt verdiğini kontrol eder (blok düzenleyici ve Elementor için gereklidir).
   - **Medya yazma testi** — yüklemeler klasöründe yazma iznini doğrular.
   - **Ortak blok önizlemesi** — Elementor’un etkin olduğunu ve ortak blok önizlemelerinin yüklenebildiğini doğrular.
3. Parola, e-posta veya özel kod içermeyen maskelenmiş tanılama JSON dosyasını (`gnn-support.json`) indirmek için **Destek özetini indir** düğmesine tıklayın.

---

## 2. Demo Kurulumu veya Sıfırlama Yarıda Durdu

Demo kurulumu ve site sıfırlama kısa adımlar halinde çalışır:

- **Yarım kalan demo kurulumu**: Aynı yönetici hesabıyla **GNN → Tema Ayarları → Hazır siteler** sekmesine dönün ve **Kuruluma devam et** düğmesine tıklayın. İşlem yeniden silme yapmadan devam eder.
- **Yarım kalan WordPress sıfırlaması (Wipe)**: Sıfırlama tamamlanana kadar ziyaretçiler `503` bakım yanıtı görür. Aynı yönetici hesabıyla **GNN → Tema Ayarları → Bakım** sekmesine dönün ve **Sıfırlamaya devam et** düğmesine tıklayın.

---

## 3. "Demo siteyi yükle" Düğmesi Devre Dışı

**GNN → Tema Ayarları → Hazır siteler → Hazır site** ekranında **Demo siteyi yükle** düğmesi, **Elementor** (`3.6` veya üstü) etkin olmadığında devre dışıdır. Elementor’u ekranın üstündeki eklenti kartından veya **Eklentiler** sekmesinden kurup etkinleştirin.

---

## 4. Ayarlar Kaydedilmiyor veya Çakışma Hatası Veriyor

- **Başka bir sekmede değişiklik yapıldı**: Panel sayfasını yenileyip değişikliğinizi tekrar uygulayın.
- **Başka bir ayar işlemi sürüyor**: Diğer işlemin bitmesini bekleyin (kilit 5 dakika sonra otomatik açılır) ve sayfayı yenileyin.
- **Özel betik alanları kaydedilmedi**: **Özel kod** alanları ve demo paketi dışa aktarma/yükleme işlemleri `unfiltered_html` yetkisi gerektirir.
- **Geçersiz renk veya sayı**: Vurgulanan alanda geçerli bir `#RRGGBB` / `#RGB` renk kodu veya izin verilen aralıkta bir değer olduğunu kontrol edin.

---

## 5. Koyu / Açık Mod Düğmesi Görünmüyor veya Site Tek Modda Kalıyor

- **GNN → Tema Ayarları → Üst Bölüm → Öğeler** bölümüne gidin ve **Tema anahtarı** seçeneğini kontrol edin.
- **Tema anahtarı** kapalıyken düğme gizlenir ve her ziyaretçi tarayıcıdaki eski tercihinden bağımsız olarak **GNN → Tema Ayarları → Genel** altındaki **Varsayılan mod** görünümünü görür.
- Ziyaretçilerin mod değiştirebilmesi için **Tema anahtarı** seçeneğini açın (isteğe bağlı olarak **Genel** altında **Her ziyaretçinin seçimini hatırla** seçeneğini de etkinleştirin).

---

## 6. Ana Sayfadaki GNN Slider Görünmüyor

1. **Ayarlar → Okuma** altında *Ana sayfa görünümü* seçeneğinin **Sabit sayfa** olduğunu doğrulayın.
2. Ana sayfanın şablonunu kontrol edin: Elementor sayfaları ile **Mimarlık Vitrini** / **Tasarım Profili Vitrini** şablonları vitrin alanını sayfa içeriğinde yönetir. Elementor içinde **GNN Slider** bileşenini kullanın.
3. **GNN → Tema Ayarları → Genel → Hero slider** altında **Vitrin yerleşimi** seçeneğinin **Tema slayt gösterisi yok** olmadığını ve **Slayt grubu** seçiminin slaytlarınızla eşleştiğini (veya *Slaytlar* olduğunu) doğrulayın.
4. **GNN → Slider** (**GNN Content** eklentisini gerektirir) altında her slaytın **Yayımlanmış** ve boş olmayan bir **Başlık** alanına sahip olduğundan emin olun.

---

## 7. Demo Paketi Yükleme veya Dışa Aktarma Başarısız

- **ZIP uzantısı yok**: Sunucu sağlayıcınızdan PHP `zip` uzantısını etkinleştirmesini isteyin.
- **Yükleme başarısız**: `.zip` dosyası sunucu yükleme sınırını veya paket sınırlarını aşıyor (`256 MiB` toplam, medya dosyası başına `32 MiB`, `8 MiB` bildirim, `2.000` kayıt, `1.000` terim).
- **İzin verilmeyen dosyalar**: Çalıştırılabilir dosyalar ve SVG dosyaları demo paketlerinde reddedilir.

---

## 8. "WordPress’i sıfırla" (Wipe) Kullanılamıyor

**Bakım → WordPress’i sıfırla** şu durumlarda engellenir:

- WordPress **Çoklu site (Multisite)** modunda çalışıyorsa veya özel kullanıcı tabloları kullanıyorsa.
- Aynı veritabanı önekini başka bir kurulum paylaşıyorsa.
- Kalıcı önbellek eklentisi (drop-in) etkinse (sıfırlamadan önce kalıcı önbelleği kapatın).
- Yüklemeler klasörü `wp-content` dışındaysa, tema/eklenti klasörleriyle çakışıyorsa veya sembolik bağlantı (symlink) içeriyorsa.
