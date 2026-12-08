# ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi

## Proje Amacı

Yazılı sınav cevaplarını öğretmenin belirlediği ölçütlere göre değerlendirmek ve yapay zekâ desteğini öğretmen onayıyla birleştirmek. Öğrenci, öğretmenin yayımladığı son puanı ve geri bildirimi görür.

## Kapsam

Yerel demo, öğretmen ve öğrenci rolleriyle tek yazılı sorulu bir sınavı kapsar. Her ölçütün bir azami puanı vardır. Demo, kurgusal hesapları ve cevapları kullanır.

## Değerlendirme Akışı

1. Öğretmen soruyu ve öğrenciye kapalı puanlama ölçütlerini girer.
2. Öğrenci soruyu ve azami toplam puanı görür. Cevabını gönderir ve teslim onayı alır.
3. Öğretmen cevabı inceler. Dilerse yapay zekâdan ölçüt bazında puan ve gerekçe ister.
4. Öğretmen son puanları ve geri bildirimi kaydeder ve notu yayımlar.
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
3. Öğretmen hesabında sınavın teslim listesini açın. Öğrencinin cevabını seçin, iki ölçütün puanını ve geri bildirimini girin, ardından **Notu yayımla** seçeneğine basın.
4. Öğrenci ekranını yenileyip toplam puanı ve öğretmenin yayımladığı geri bildirimleri kontrol edin. İkinci öğrenci hesabında ilk öğrencinin teslim bağlantısını açmayı deneyin. Sayfa HTTP 404 döndürür.

Yapay zekâ özelliğini denemek için OpenAI anahtarınızı yerel `.env` dosyasında `OPENAI_API_KEY` alanına ekleyin. `OPENAI_GRADING_MODEL` varsayılanı `gpt-5-mini` değeridir. Daha önce yapılandırmayı önbelleğe aldıysanız `php artisan config:clear` çalıştırın. Yayımlanmamış bir teslimde **Yapay zekâ önerisi al** seçeneğini kullanın. Anahtar boşken elle değerlendirme çalışır.

## Tasarım Kararları

- **Oturum ve izinler.** Laravel Fortify giriş, çıkış ve başarısız giriş sınırını yönetir. Laravel politikaları öğretmenin sınav sahipliğini ve öğrencinin teslim sahipliğini denetler. Livewire işlemleri de yetkiyi sunucuda tekrar denetler.
- **Soru ve teslim.** Sınav ve tek soru aynı SQLite işlemi içinde kaydedilir. Öğrenci ve soru çifti benzersizdir. Ölçütler öğretmene özeldir. Sıraları ve azami puanları oluşturulduktan sonra sabit kalır.
- **Yayım.** Sunucu her puanı ölçüt aralığıyla doğrular ve toplamı hesaplar. Son değerlendirme, onaylayan öğretmen ve yayım zamanı birlikte kaydedilir. Öğrenciye toplam puan ve öğretmenin onayladığı geri bildirim yalnızca yayımdan sonra gönderilir.
- **Yapay zekâ önerisi.** Öğretmen isteyince sunucu OpenAI Responses API’ye soruyu, ölçütleri ve cevabı gönderir. Öğrenci cevabı değerlendirme girdisi olarak ayrı iletilir. `store: false` ayarı kullanılır. Sunucu ölçüt kimliklerini ve puan aralıklarını denetler, ilk geçerli öneriyi ayrı saklar ve yayım yetkisini öğretmende tutar. API erişilemediğinde öğretmen elle değerlendirebilir.

## Ekran Görüntüleri

1. [Sınav oluşturma](screenshots/01-sinav-olusturma.png) – Tek soru, 4 ve 6 puanlık ölçütler.
2. [Cevap teslimi](screenshots/02-cevap-teslimi.png) – Teslim onayı ve bekleyen değerlendirme.
3. [Öğretmen incelemesi](screenshots/03-ogretmen-incelemesi.png) – Öğrenci cevabı, ölçütler, elle girilen puanlar ve geri bildirim.
4. [Yayımlanan öğrenci sonucu](screenshots/04-yayimlanan-sonuc.png) – 8/10 toplam puan ve yayımlanan öğretmen geri bildirimi.
5. **Yapay zekâ önerisi ekranı** – Beklemede. Canlı API anahtarıyla bir öneri alındıktan sonra eklenecek.

## Test Sonuçları

Uçtan uca demo 27 Kasım 2026’da tamamlandı. Güncel testler ve ölçütlerin görünürlüğü 8 Aralık 2026’da doğrulandı.

| Kontrol | Gözlenen sonuç |
| --- | --- |
| `php artisan test` | 19 test ve 164 doğrulama başarılı. |
| `npm run build` | Vite üretim derlemesi tamamlandı. |
| `vendor/bin/pint --test` | PHP biçim denetimi başarılı. |
| Yetki ve görünürlük | Başka öğrencinin teslimine ve başka öğretmenin sınavına erişim engellendi. Yayımlanmamış not öğrenciye gösterilmedi. Sınav listesinde, cevap ekranında ve sonuç ekranında özel ölçütler öğrenciye iletilmedi. |
| Puan ve tekrarlar | Geçersiz puanlar reddedildi. Tekrar teslim ilk cevabı, tekrar yayım ilk notu değiştirmedi. |
| OpenAI HTTP taklidi | Geçerli öneri kaydedildi. Öğretmen tarafından değiştirilen son puan ayrı saklandı. Geçersiz puan, bilinmeyen, yinelenen veya eksik ölçüt reddedildi. Bağlantı hatası, model reddi ve eksik yanıt öneri oluşturmadan ele alındı. HTTP 503 hatasından sonra öğretmen notu elle yayımladı. |
| Tarayıcı demosu | Ayrı Chrome oturumlarında 10 puanlık sınav oluşturuldu, cevap teslim edildi ve 8/10 puan yayımlandı. Öğrenci yayımdan önce puanı göremedi. İkinci öğrenciye aynı teslim bağlantısı yayım öncesinde ve sonrasında HTTP 404 döndürdü. |
| Ölçütlerin gizliliği | Chrome’da öğretmen ölçütleri gördü. Öğrenciler soru ve sonuç ekranlarında ölçütleri görmedi. Yayımlanan 8/10 puan ve geri bildirim öğrenci hesabında görünmeye devam etti. |
| API anahtarı olmadan demo | Öğretmen anahtarın eksik olduğunu belirten mesajı gördü ve aynı oturumda notu elle yayımladı. |
| Canlı OpenAI çağrısı | Beklemede. Yerel demo için API anahtarı yapılandırılmadı. |

## Rapor Teslimi

Öğretmenin Google Dokümanlar şablonu ve son PDF beklemede.
