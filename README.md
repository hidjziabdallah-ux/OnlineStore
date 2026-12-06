# OnlineStore
Laravel Online Store project using Repository Strategy and Observer design patterns
OnlineStore

Laravel kullanılarak geliştirilmiş çevrimiçi mağaza projesidir.

Kullanılan Tasarım Kalıpları

* Repository Pattern: Veritabanı işlemlerini yönetir.
* Strategy Pattern: Farklı ödeme yöntemlerini yönetir.
* Observer Pattern: Yeni sipariş oluşturulduğunda işlem kaydı tutar.

Gereksinimler

* PHP
* Composer
* Laravel
* MySQL veya SQLite

Kurulum ve Çalıştırma

1. Projeyi bilgisayarınıza indirin.
2. Terminalde proje klasörünü açın.
3. Bağımlılıkları yükleyin:

composer install

4. Ortam dosyasını oluşturun:

cp .env.example .env

5. Uygulama anahtarını oluşturun:

php artisan key:generate

6. Veritabanı ayarlarınızı .env dosyasında yapılandırın.
7. Veritabanı tablolarını oluşturun:

php artisan migrate

8. Uygulamayı başlatın:

php artisan serve

Tarayıcıdan http://127.0.0.1:8000 adresini açın.

Geliştirici

OnlineStore Laravel Projesi
