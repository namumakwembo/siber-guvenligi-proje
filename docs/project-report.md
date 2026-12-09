# ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi

## Proje Amacı

Yazılı sınav cevaplarını öğretmenin belirlediği ölçütlere göre değerlendirmek ve yapay zekâ desteğini öğretmen onayıyla birleştirmek. Öğrenci, öğretmenin yayımladığı son puanı ve geri bildirimi görür.

## Kapsam

Yerel demo, öğretmen ve öğrenci rolleriyle tek yazılı sorulu bir sınavı kapsar. Her ölçütün bir azami puanı vardır. Demo, kurgusal hesapları ve cevapları kullanır.

## Değerlendirme Akışı

1. Öğretmen soruyu ve öğrenciye kapalı puanlama ölçütlerini girer.
2. Öğrenci soruyu ve azami toplam puanı görür. Cevabını gönderir ve teslim onayı alır.
3. Öğretmen cevabı açar ve **Yapay zekâ önerisi al** düğmesine basar. İstek, yanıt, puan doğrulama ve kayıt adımları sırayla güncellenir.
4. Öğretmen sağ panelde toplam puanı ve ölçütlere ait gerekçeleri inceler. **Notu yayımla** düğmesiyle sonucu onaylar.
5. Öğrenci yayımlanmış sonucu kendi hesabından görüntüler.

## Kurulum ve Demo

Demo PHP 8.5, Composer, Node.js 24 ve PHP SQLite uzantısıyla doğrulandı. Yeni bir kopyada aşağıdaki komutları proje dizininden çalıştırın.

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8010
```

[Demo girişini açın](http://127.0.0.1:8010/login). Bu hesaplar `local` ortamında oluşturulan kurgusal demo verileridir.

| Rol | E-posta | Demo parolası |
| --- | --- | --- |
| Öğretmen | `ogretmen@sinav.test` | `Ogretmen-Demo-2026!` |
| Öğrenci | `ogrenci@sinav.test` | `Ogrenci-Demo-2026!` |
| İkinci öğrenci | `ogrenci2@sinav.test` | `Ikinci-Ogrenci-Demo-2026!` |

Kurulu yerel kopyada 8/10 puanla tamamlanmış bir örnek bulunur. Akışı yeniden denemek için yeni bir sınav adı kullanın.

1. Öğretmen olarak giriş yapın. **Sınav oluştur** seçeneğiyle “Kimlik Doğrulama ve Yetkilendirme” başlıklı bir sınav açın. Soru olarak “Kimlik doğrulama ve yetkilendirme arasındaki farkı açıklayın. Bir örnek verin.” yazın. Doğru tanımlar için 4, uygun örnek için 6 puan verin.
2. Ayrı bir tarayıcı profili veya gizli pencere kullanarak öğrenci olarak giriş yapın. Sınavı seçin ve cevabınızı teslim edin. Teslim ekranında **Değerlendirme bekleniyor** durumunu görün.
3. Öğretmen hesabında sınavın teslim listesini açın ve öğrencinin cevabını seçin. **Yapay zekâ önerisi al** düğmesine basın. Sağ panelde sonuç görünür görünmez puanı ve gerekçeleri inceleyin, ardından **Notu yayımla** düğmesine basın.
4. Öğrenci ekranını yenileyip toplam puanı ve öğretmenin yayımladığı geri bildirimleri kontrol edin. İkinci öğrenci hesabında ilk öğrencinin teslim bağlantısını açmayı deneyin. Sayfa HTTP 404 döndürür.

Sunumda aynı teslimi yeniden değerlendirmek için sonuç panelindeki **Öneriyi sil** düğmesine basın ve işlemi onaylayın. Ardından **Yapay zekâ önerisi al** düğmesiyle adımları baştan gösterin. Bu işlem yayımlanmamış öneriler için kullanılabilir.

Demo değerlendirmesi için OpenAI anahtarınızı yerel `.env` dosyasında `OPENAI_API_KEY` alanına ekleyin. `OPENAI_GRADING_MODEL` varsayılanı `gpt-5-mini` değeridir. Daha önce yapılandırmayı önbelleğe aldıysanız `php artisan config:clear` çalıştırın. Eksik anahtar veya API hatası durumunda teslim beklemede kalır. Sorun giderildikten sonra öğretmen yeniden öneri isteyebilir.

## Tasarım Kararları

- **Oturum ve izinler.** Laravel Fortify giriş, çıkış ve başarısız giriş sınırını yönetir. Laravel politikaları öğretmenin sınav sahipliğini ve öğrencinin teslim sahipliğini denetler. Livewire işlemleri de yetkiyi sunucuda tekrar denetler.
- **Soru ve teslim.** Sınav ve tek soru aynı SQLite işlemi içinde kaydedilir. Öğrenci ve soru çifti benzersizdir. Ölçütler öğretmene özeldir. Sıraları ve azami puanları oluşturulduktan sonra sabit kalır.
- **Yayım.** Sunucu, yayımlarken kayıtlı ve doğrulanmış yapay zekâ sonucunu kullanır. Son değerlendirme, onaylayan öğretmen ve yayım zamanı birlikte kaydedilir. Öğrenciye toplam puan ve öğretmenin onayladığı geri bildirim yalnızca yayımdan sonra gönderilir.
- **Yapay zekâ önerisi.** Öğretmen isteyince sunucu OpenAI Responses API’ye soruyu, ölçütleri ve cevabı gönderir. Öğrenci cevabı değerlendirme girdisi olarak ayrı iletilir. `store: false` ayarı kullanılır. Sunucu ölçüt kimliklerini ve puan aralıklarını denetler, toplamı hesaplar ve geçerli öneriyi son nottan ayrı saklar. İşlem adımları Livewire ile sırayla gösterilir. Kayıtlı puan ve gerekçeler, öğretmenin incelemesi için sağ panelde görünür.

## Ekran Görüntüleri

1. [Sınav oluşturma](screenshots/01-sinav-olusturma.png) – Tek soru, 4 ve 6 puanlık ölçütler.
2. [Cevap teslimi](screenshots/02-cevap-teslimi.png) – Teslim onayı ve bekleyen değerlendirme.
3. [Öğretmen incelemesi](screenshots/03-ogretmen-incelemesi.png) – İlk prototipteki inceleme ekranı.
4. [Yayımlanan öğrenci sonucu](screenshots/04-yayimlanan-sonuc.png) – 8/10 toplam puan ve yayımlanan öğretmen geri bildirimi.
5. [Yapay zekâ değerlendirme adımları](screenshots/05-yapay-zeka-adimlari.png) – Öğretmen yanıtı beklerken güncellenen adımlar. Görsel, HTTP taklidiyle alındı.
6. [Yapay zekâ sonucu ve yayım onayı](screenshots/06-yapay-zeka-sonucu.png) – Sağ panelde 9/10 puan, ölçüt gerekçeleri ve **Öneriyi sil** ile **Notu yayımla** düğmeleri. Görsel, HTTP taklidiyle alındı.

## Test Sonuçları

İlk uçtan uca demo 27 Kasım 2026’da tamamlandı. Yapay zekâ sonucu ve öğretmen onayı akışı 8 Aralık 2026’da doğrulandı.

| Kontrol | Gözlenen sonuç |
| --- | --- |
| `php artisan test` | 21 test ve 214 doğrulama başarılı. |
| `npm run build` | Vite üretim derlemesi tamamlandı. |
| `vendor/bin/pint --test` | PHP biçim denetimi başarılı. |
| Yetki ve görünürlük | Başka öğrencinin teslimine ve başka öğretmenin sınavına erişim engellendi. Yayımlanmamış not öğrenciye gösterilmedi. Sınav listesinde, cevap ekranında ve sonuç ekranında özel ölçütler öğrenciye iletilmedi. |
| Puan ve tekrarlar | Geçersiz puanlar reddedildi. Tekrar teslim ilk cevabı, tekrar yayım ilk notu değiştirmedi. Eski bir inceleme oturumundan gelen işlemler yeni öneriyi silemedi veya yayımlayamadı. |
| OpenAI HTTP taklidi | Geçerli öneri kaydedildi ve öğretmen aynı puan ve gerekçeleri yayımladı. Geçersiz puan ve bilinmeyen, yinelenen veya eksik ölçüt reddedildi. Bağlantı hatası, model reddi, eksik yanıt ve HTTP 503 durumlarında teslim beklemede kaldı. |
| Tarayıcı demosu | Ayrı Chrome oturumlarında sıralı işlem adımları ve sağ paneldeki 9/10 öneri HTTP taklidiyle doğrulandı. Öğrenci puanı ve geri bildirimi ancak öğretmen yayımladıktan sonra gördü. Öğretmen öneriyi silip aynı cevap için değerlendirmeyi baştan çalıştırabildi. HTTP 503 sonrasında da yeniden istek gönderebildi. |
| Ölçütlerin gizliliği | Chrome’da öğretmen ölçütleri gördü. Öğrenciler soru ve sonuç ekranlarında ölçütleri görmedi. Yayımlanan 8/10 puan ve geri bildirim öğrenci hesabında görünmeye devam etti. |
| API anahtarı olmadan demo | Anahtar boşken açıklayıcı uyarı gösterildi ve API isteği gönderilmedi. |
| Canlı OpenAI sonucu | Daha önce canlı çağrıyla üretilen 0/10 örnek sonuç yeni öğretmen panelinde doğrulandı. Bu değişikliğin tarayıcı testinde HTTP taklidi kullanıldı. |

## Rapor Teslimi

Öğretmenin Google Dokümanlar şablonu ve son PDF beklemede.
