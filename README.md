# ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi

Laravel, Livewire ve SQLite ile çalışan yerel dönem projesi demosu.

[Kurulum, demo hesapları ve proje raporu](docs/project-report.md)

## Forge için örnek sınavlar

Dağıtım tamamlandıktan sonra Forge **Commands** alanında çalıştırın.

```bash
php artisan db:seed --class=SampleExamSeeder --force
```

Komut `ogretmen@sinav.test` ve `ogrenci@sinav.test` hesaplarını ve üç adet 10 puanlık sınavı hazırlar. Yeni hesapların rastgele üretilen parolaları komut çıktısında görünür. Tekrar çalıştırıldığında mevcut parolalar ve sınavlar korunur.
