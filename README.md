Kalite Sihirbazı & LaraQuality
======

<p align="center">
Kalite yönetimi için hazırlanmış içinde hemen hemen tüm kalite faaliyetlerini eksiksiz yönetmenizi sağlayacak modüller barındıran online yönetim paneli.
</p>

<p align="center">
<b>Kullanılan teknolojiler</b>
<br>
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" />
  <img src="https://img.shields.io/badge/Vue.js-35495E?style=for-the-badge&logo=vuedotjs&logoColor=4FC08D" />
</p>
<hr>
<p align="center">
<b>Geliştirmenin devam edebilmesi için beni destekleyebilirsiniz</b>
<br/>
<a href="https://ko-fi.com/sinanaydogan" target="_blank">
    <img src="https://ko-fi.com/img/githubbutton_sm.svg">
</a>

</p>

<p align="center">
<a href="https://www.buymeacoffee.com/sinanaydogan">
    <img src="https://img.buymeacoffee.com/button-api/?text=Buy me a coffee&emoji=&slug=sinanaydogan&button_colour=FFDD00&font_colour=000000&font_family=Lato&outline_colour=000000&coffee_colour=ffffff">
</a>
</p>


Gereklilikler
------
1. PHP en az v.8.4
2. DB server (PostgreSQL tavsiye edilir)
3. [composer en az v.2](https://getcomposer.org/)
4. [nodejs en az v.22](https://nodejs.org/)
5. Gereklilikler hakkında daha fazla bilgi için [Laravel](https://laravel.com/) ve [Inertia](https://inertiajs.com/) sitelerini ziyaret ediniz.


Kurulum / Standart
------

1. ```npm install```
2. ```composer install```
3. .env.example dosyasını kopyalayın ve adını .env olarak değiştirin
4. Temiz bir veri tablosu oluşturun
5. Veri tabanı bilgilerinizi .env içinde yer alan DB_ ön eki ile başlayan alanlara ekleyin
6. Sırasıyla aşağıda yer alan komutları komut satırınızdan(cmd) çalıştırın. Projenin olduğun dizinde olduğunuzu kontrol edin.
7. ```php artisan migrate --seed```
8. ```php artisan storage:link```
9. ```php artisan key:generate```
10. ```npm run hot```
11. ```php artisan serve```
12. ```http://localhost:8000 sayfasına gidin```

Kurulum / Docker (yerel)
------
Bilgisayarınızda PHP, composer veya node kurulu olmasına gerek yoktur; yalnızca Docker yeterlidir.

1. Repoyu klonlayın: ```git clone https://github.com/sinan-aydogan/KaliteSihirbazi.git``` ve ```cd KaliteSihirbazi```
2. Konteynerleri derleyip başlatın: ```docker compose up -d --build```
3. Uygulama: ```http://localhost:8090``` · Mailpit (giden e-postalar): ```http://localhost:8025```

Compose; uygulamayı, PostgreSQL 17'yi ve Mailpit'i başlatır. Uygulama ilk açılışta migration'ları kendisi çalıştırır. Kaynak kod imaja kopyalandığı için kodu değiştirdikten sonra ```docker compose up -d --build``` ile yeniden derleyin.

Yerel `.env` dosyanız bu ortamı etkilemez. Ayarları `KS_` önekli değişkenlerle değiştirebilirsiniz (komut satırında ya da proje dizinindeki `.env` dosyasında):

| Değişken | Varsayılan | Açıklama |
|---|---|---|
| `KS_APP_PORT` | `8090` | Uygulamanın bilgisayarınızda açılacağı port |
| `KS_DB_PORT` | `5433` | PostgreSQL'in bilgisayarınıza açılan portu |
| `KS_MAIL_UI_PORT` | `8025` | Mailpit arayüzü portu |
| `KS_SMS_DRIVER` | `log` | Yerel denemede SMS'ler gönderilmez, log'a yazılır. Gerçek gönderim için `netgsm`, `iletimerkezi` veya `verimor` ve aşağıdaki bilgiler |
| `KS_SMS_SENDER`, `KS_NETGSM_API_KEY`, `KS_ILETIMERKEZI_KEY`, `KS_ILETIMERKEZI_HASH`, `KS_VERIMOR_USERNAME`, `KS_VERIMOR_PASSWORD` | | SMS başlığı ve sağlayıcı bilgileri |
| `KS_SEED_DATABASE` | `false` | `true` ise örnek veriler **bir kez** eklenir (aşağıya bakın) |
| `KS_APP_KEY` | yerel anahtar | Uygulama şifreleme anahtarı |

Örnek: ```KS_APP_PORT=9000 KS_SEED_DATABASE=true docker compose up -d```

**Örnek veriler tek seferlik yüklenir:** `KS_SEED_DATABASE=true` ile ilk açılışta seeder'lar çalışır ve bu durum kalıcı storage volume'una kaydedilir. Değişken `true` kalsa bile sonraki açılışlarda seeder tekrar çalışmaz. Örnek verileri yeniden yüklemek için konteyneri bir kez değişken olmadan (ya da `false` ile) başlatın, ardından tekrar `true` yapın.

Seeder'lar yalnızca **boş** bir veritabanına veri ekleyebilir; veritabanında zaten veri varsa seeder atlanır ve uygulama normal şekilde açılır. Yerelde her şeyi sıfırdan kurmak için ```docker compose down -v``` (veritabanı ve dosyalar silinir) ardından ```KS_SEED_DATABASE=true docker compose up -d``` kullanın.

Kurulum / Docker imajı (PANELICA ve sunucular)
------
PANELICA'daki imaj kökteki `Dockerfile`'dan derlenir. Konteyner içinde uygulama varsayılan olarak **8000** portunu dinler; dışarıya hangi portun açılacağı PANELICA'da (ya da `docker run -p <port>:8000` ile) belirlenir. Konteynere verilebilecek ortam değişkenleri:

| Değişken | Varsayılan | Açıklama |
|---|---|---|
| `PORT` | `8000` | Konteyner içinde dinlenen port |
| `APP_KEY` | boş | Mutlaka sabit bir değer verin; boşsa her açılışta yeni anahtar üretilir ve oturumlar düşer |
| `APP_URL` | | Uygulamanın dışarıdan erişilen adresi |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | | PostgreSQL bağlantısı (`DB_CONNECTION=pgsql`) |
| `SEED_DATABASE` | | `true` ise seeder'lar **bir kez** çalışır; tekrar için bir kez `false` ile başlatıp yeniden `true` yapın |
| `DEMO_MODE` | | `true` ise seeder'lar her açılışta çalışır (demo sıfırlama) |
| `PHP_CLI_SERVER_WORKERS` | `4` | Eşzamanlı PHP işçi sayısı |
| `QUEUE_CONNECTION` | `database` | Bildirim e-postaları kuyrukta gönderilir |
| `CONTAINER_ROLE` | `all` | `all`: web + kuyruk işçisi + zamanlayıcı aynı konteynerde. Ayrı konteynerler için `web`, `worker`, `scheduler` |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | | Bildirim e-postaları için SMTP ayarları |
| `SMS_DRIVER` | | Bildirimlerde SMS kanalı: `netgsm`, `iletimerkezi`, `verimor` veya `log`. Boş bırakılırsa SMS kapalıdır |
| `SMS_SENDER` | | Sağlayıcıda onaylı SMS başlığı |
| `NETGSM_API_KEY` | | Netgsm portalındaki API anahtarı (API v3) |
| `ILETIMERKEZI_KEY`, `ILETIMERKEZI_HASH` | | İleti Merkezi panelindeki API anahtarı ve hash |
| `VERIMOR_USERNAME`, `VERIMOR_PASSWORD` | | Verimor hesap numarası (90850...) ve API şifresi. Sunucu IP'si Verimor panelinde izinli olmalı |

Kalıcı veri için `/app/storage` dizinini bir volume'a bağlayın.

Demo Bilgileri
------
- LaraQuality
  - **Demo:** *[https://laraquality.dev](https://laraquality.dev)*
  - **Email:** *admin@laraquality.dev*
  - **Password:** *admin*
- Kalite Sihirbazı
  - **Demo:** *[https://kalitesihirbazi.com.tr](https://kalitesihirbazi.com.tr)*
  - **Email:** *yonetici@kalitesihirbazi.com.tr*
  - **Password:** *admin*

## Yardım

Daha fazla bilgiye veya desteğe ihtiyacın varsa:
- Discord kanalımıza katılabilirsin: [Discord Channel](https://discord.gg/TnjA2GqYmw)

<!-- GitAds-Verify: ANNWBW1FK1K2OFGD3RL8TB6KALNMNSQ3 -->
## GitAds Sponsorlu
[![Sponsored by GitAds](https://gitads.dev/v1/ad-serve?source=sinan-aydogan/kalitesihirbazi@github)](https://gitads.dev/v1/ad-track?source=sinan-aydogan/kalitesihirbazi@github)

### Sponsorlar

> :metal: Eğer beni desteklemek istiyorsanız [admin@tailadmin.dev](mailto:admin@tailadmin.dev) üzerinden benimle iletişime geçebilir veya [Github üzerinden Sponsorum Olabilirsiniz](https://github.com/sponsors/sinan-aydogan)

---

#### Ana Kaynaklar

- [Tailwind](https://tailwindcss.com/)
- [Vue](https://vuejs.org/)
- [Fontawesome](https://fontawesome.com/)

#### Alt Yapılar

composer.json ve package.json dosyalarına göz atınız. Projemizde kullandığımız paketlerin sahiplerine ve topluluklarına en içten teşekkürlerimi sunarım.

---
Lisans
------
Kalite Sihirbazı ve Laraquality [MIT license](https://opensource.org/licenses/MIT) lisansı ile yayınlanan açık kaynak bir projedir.

<p align="center">

<a href="https://ko-fi.com/sinanaydogan" target="_blank">
    <img src="https://ko-fi.com/img/githubbutton_sm.svg">
</a>

</p>

<p align="center">
<a href="https://www.buymeacoffee.com/sinanaydogan">
    <img src="https://img.buymeacoffee.com/button-api/?text=Buy me a coffee&emoji=&slug=sinanaydogan&button_colour=FFDD00&font_colour=000000&font_family=Lato&outline_colour=000000&coffee_colour=ffffff">
</a>
</p>

<!-- GitAds-Verify: ANNWBW1FK1K2OFGD3RL8TB6KALNMNSQ3 -->
