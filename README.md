# Trendyol Pazaryeri Ürün Entegrasyonu

Trendyol pazaryerindeki ürünlerinizi tek tıkla kolayca WooCommerce altyapılı e-ticaret sitenize aktarmanızı ve stok/fiyat senkronizasyonunu yönetmenizi sağlayan WordPress eklentisidir.

## 🌟 Özellikler

- **Tek Tıkla Ürün Aktarımı:** Trendyol mağazanızdaki ürünleri (görseller, varyasyonlar, fiyatlar) tüm detaylarıyla WooCommerce mağazanıza aktarır.
- **Otomatik Senkronizasyon (Cron Jobs):** Belirlediğiniz zaman dilimlerinde arkaplanda düzenli çalışarak Trendyol'daki ürünlerinizle sitenizdeki ürünlerin **stok** ve **fiyat** bilgilerini eşitler.
- **Resmi API Entegrasyonu:** Mağazanızı Trendyol Seller API ile doğrudan ve güvenli bir şekilde bağlar.
- **Kullanıcı Dostu Arayüz:** Karmaşık ayarlardan uzak, satıcı bilgileriyle hızlı erişim sağlayacağınız pratik kontrol paneli.

## ⚙️ Gereksinimler

- WordPress 5.0 veya üzeri
- **WooCommerce** Eklentisi (Aktif ve kurulu olmalıdır)
- Trendyol Satıcı (Seller) Hesabı ve API Bilgileri

## 🚀 Kurulum

1. Repoyu bilgisayarınıza indirin veya klonlayın.
2. `trendyol-pazaryeri` klasörünü sunucunuzdaki `wp-content/plugins/` dizini altına yükleyin.
3. WordPress yönetim panelinizden **Eklentiler > Yüklü Eklentiler** sekmesine gidin.
4. **Trendyol Pazaryeri Ürün Entegrasyonu** eklentisini bulup **Etkinleştir** butonuna tıklayın.

## 📖 Kullanım

Eklenti başarıyla aktif edildiğinde, WordPress sol menüsünde entegrasyona ait bir sekme belirecektir.

1. **API Ayarları:** Eklenti menüsüne girerek Trendyol tarafındaki "Satıcı ID", "API Anahtarı" ve "API Şifresi" bilgilerinizi kaydedin.
2. **Ürün Çekme:** Arayüz üzerinden aktarımı başlatın. Ürünler sırasıyla WooCommerce veritabanına eklenecektir.
3. **Zamanlanmış Görevler:** Stok ve fiyat güncellemelerinin hangi aralıklarla yapılacağını yapılandırın. Sistem otomatik olarak senkronize çalışmaya başlayacaktır.

## 📝 Lisans ve Yazar Bilgileri

Bu eklenti ticari lisanslıdır. 
- Yazar: [HidemYas](https://www.hidemyas.org/)
- Versiyon: 1.0.0
