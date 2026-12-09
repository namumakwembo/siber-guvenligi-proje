# ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi

Laravel, Livewire ve SQLite ile çalışan yerel dönem projesi demosu.

[Kurulum, demo hesapları ve proje raporu](docs/project-report.md)

## Forge için örnek sınavlar

Dağıtım tamamlandıktan sonra Forge **Commands** alanında çalıştırın.

```bash
php artisan db:seed --class=SampleExamSeeder --force
```

Komut, [proje raporundaki üç kurgusal hesabı](docs/project-report.md#kurulum-ve-demo) ve üç adet 10 puanlık sınavı hazırlar. Bu demo hesaplarının parolaları rapordaki değerlerle eşitlenir. Tekrar çalıştırıldığında sınavlar çoğalmaz.
