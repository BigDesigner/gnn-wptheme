# 2. Kurulum

GNN temasını tema ZIP dosyasını kullanarak doğrudan WordPress yönetim panelinden kurabilirsiniz.

## Adım 1: Temayı Yükleyin ve Etkinleştirin

1. Yönetici hesabıyla WordPress yönetim paneline giriş yapın.
2. **Görünüm → Temalar → Yeni Ekle → Tema Yükle** yolunu izleyin.
3. `gnn.zip` (veya `gnn-VERSION.zip`) dosyasını seçip **Şimdi Kur** düğmesine tıklayın.
4. **Etkinleştir** düğmesine tıklayın.

![Tema yükleme](screenshots/02-theme-upload.png)

> Ek dosyalar içeren bir dış arşiv değil, doğrudan kurulabilir tema ZIP dosyasını (`gnn.zip`) yükleyin.

## Adım 2: İsteğe Bağlı Alt Tema (`gnn-child`)

Özel PHP kodu eklemek veya şablon dosyalarını değiştirmek istiyorsanız, ana tema güncellemelerinde değişikliklerinizin korunması için alt temayı kurun:

1. Ana **GNN** temasını kurulu bırakın.
2. **Görünüm → Temalar → Yeni Ekle → Tema Yükle** ekranından `gnn-child.zip` dosyasını yükleyip etkinleştirin.
3. İlk etkinleştirmede eksik ana tema marka ayarları ve menü atamaları otomatik kopyalanır.

Özel PHP veya şablon değişikliği yapmayacaksanız bu adımı atlayabilirsiniz.

## Adım 3: Eklentileri Kurun

GNN eklentileri otomatik olarak kurmaz. Desteklenen eklentileri tema panelinden kurabilirsiniz:

1. **GNN → Tema Ayarları → Eklentiler** sekmesini açın.
2. İhtiyacınız olan eklentileri kurup etkinleştirin:
   - **Elementor** — *Sayfaları görsel olarak oluşturur ve düzenler. Hazır siteler için gerekli.*
   - **WooCommerce** — *Online mağaza ve ödeme sayfası ekler. İsteğe bağlı; online mağaza için gerekli.*
   - **GNN Lightbox** — *Galeri görsellerini büyüterek açar. İsteğe bağlı; görselleri büyütmek için gerekli.*
3. **Kur** düğmesine tıklayın, işlem tamamlanınca **Etkinleştir** düğmesine tıklayın.

![Eklentiler sekmesi](screenshots/02-plugins-tab.png)

Portföy projeleri, katalog ürünleri, galeri albümleri, slaytlar veya ortak bloklar kullanacaksanız **GNN Content** eklentisini de kurup etkinleştirin.

### İlk Etkinleştirmede Elementor Varsayılanları

Elementor etkinken GNN aşağıdaki Elementor seçeneklerini yalnızca daha önce ayarlanmamışsa belirler:

- **Kapsayıcı genişliği**: `1280` px.
- **Varsayılan Renkleri ve Yazı Tiplerini Devre Dışı Bırak**: bileşenlerin tema renk ve yazı tiplerini kullanması için etkinleştirilir.
- **CSS Yazdırma Yöntemi**: **Dahili Gömme**, yüklemeler CSS klasörüne yazma kısıtı olan sunucularda stil kaybını önler.

Daha önce yaptığınız Elementor seçimleri değiştirilmez.
