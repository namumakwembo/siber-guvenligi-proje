# ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi

Laravel, Livewire ve SQLite ile çalışan yerel dönem projesi demosu.

[Kurulum, demo hesapları ve proje raporu](docs/project-report.md)

## Forge için örnek sınavlar

Güncel kodu dağıttıktan sonra Forge sitesinin uygulama dizininde SSH üzerinden çalıştırın.

```bash
php artisan migrate --force
php artisan db:seed --class=SampleExamSeeder --force
```

Komut öğretmen e-posta adresini ister. Hesap yeniyse ad ve gizli parola girişi ister. İsteğe bağlı olarak öğrenci hesabı da oluşturulabilir. Öğretmenin hesabına üç adet 10 puanlık sınav eklenir. Komutu aynı öğretmenle tekrar çalıştırmak sınavları çoğaltmaz.

### Forge Commands üzerinden çalıştırma

Forge sitesinin **Settings → Environment** alanında aşağıdaki değerleri doldurun. Öğrenci hesabı isteğe bağlıdır. Mevcut hesap için e-posta yeterlidir.

```dotenv
SAMPLE_TEACHER_EMAIL=
SAMPLE_TEACHER_NAME=
SAMPLE_TEACHER_PASSWORD=
SAMPLE_STUDENT_EMAIL=
SAMPLE_STUDENT_NAME=
SAMPLE_STUDENT_PASSWORD=
```

Ortamı kaydederken yapılandırma önbelleğini yenileyin. Ardından **Commands** alanından çalıştırın.

```bash
php artisan db:seed --class=SampleExamSeeder --force --no-interaction
```

Hesaplar oluşturulduktan sonra geçici `SAMPLE_*` değişkenlerini Environment alanından kaldırıp yapılandırma önbelleğini yeniden oluşturabilirsiniz.
