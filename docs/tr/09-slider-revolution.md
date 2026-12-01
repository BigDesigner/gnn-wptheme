# 9. Slider Revolution

**Slider Revolution** ayrı satın alınıp kurulan isteğe bağlı bir üçüncü taraf eklentisidir. GNN paketi içinde yer almaz. GNN, Slider Revolution slaytını kısa kodu veya Elementor bileşeni üzerinden gösterir.

## Seçenek 1: Sabit Ana Sayfa Vitrini

Varsayılan ön sayfa şablonunu kullanan sabit bir ana sayfada yerleşik **GNN Slider** yerine Slider Revolution kullanabilirsiniz:

1. **Slider Revolution** eklentisini kurup etkinleştirin ve slider **takma adını (alias)** not edin (`A-Z`, `a-z`, `0-9`, `_`, `-`).
2. **GNN → Tema Ayarları → Genel → Hero slider** bölümünü açın.
3. **Vitrin yerleşimi** seçeneğinin **Tema slayt gösterisi yok** olmadığından emin olun.
4. **Slider kaynağı** olarak **Slider Revolution** seçin.
5. **Slider Revolution takma adı** alanına takma adı yazın (örneğin `home-hero`).
6. **Ayarları Kaydet** düğmesine tıklayın.

![Slider kaynağı ayarları](screenshots/09-slider-revolution.png)

### Geri Dönüş Davranışı

- **Slider kaynağı** olarak **Slider Revolution** seçiliyse, eklenti etkinse ve geçerli bir takma ad girilmişse sabit ana sayfa `[rev_slider alias="takma-adiniz"]` kısa kodunu işler.
- Eklenti devre dışı bırakılırsa veya takma ad boşsa ana sayfa otomatik olarak **GNN Slider**’a döner.
- **Vitrin yerleşimi** olarak **Tema slayt gösterisi yok** seçiliyse tema vitrin alanında hiçbir slider gösterilmez.
- Hazır Elementor sayfaları (ve **Mimarlık Vitrini** / **Tasarım Profili Vitrini** şablonları) vitrin alanını tema vitrin yuvası yerine sayfa içeriğinde oluşturur. Elementor sayfaları için Seçenek 2’yi kullanın.

---

## Seçenek 2: Elementor Sayfaları İçinde

Herhangi bir Elementor sayfasına Slider Revolution yerleştirmek için:

1. Slider Revolution’ın kendi **Slider Revolution** bileşenini bir kapsayıcıya sürükleyip slider’ınızı seçin veya
2. Elementor’un **Kısa Kod** bileşenini ekleyip şunu yazın:
   ```text
   [rev_slider alias="takma-adiniz"]
   ```
