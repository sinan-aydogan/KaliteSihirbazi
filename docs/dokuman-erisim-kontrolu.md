# Döküman erişim kontrolü, indirme, yazdırma ve erişim kaydı

## Kim görür, kim düzenler
Bir dökümanı görenler: oluşturan, dökümana adıyla eklenen kişiler, dökümanın türünde herhangi bir yetkisi olanlar
(yazar, inceleyen, onaylayan, görüntüleyici) ve dağıtım noktası üyeleri. Yönetici rolleri (Sistem Yöneticisi, Kalite
Yöneticisi) hepsini görür.

**Dökümana özel kişi:** Döküman ekranındaki "Erişim ve yetkili kişiler" bölümünden kişi eklenir. İki seviye vardır:
*yalnızca görüntüler* ve *görüntüler ve düzenler* (detayları günceller, yeni revizyon gönderir). Onay akışındaki
adımlar (inceleme, onay) bundan etkilenmez; onlar türdeki yetkiye bağlıdır.

**Kısıtlı döküman:** Anahtar açılınca dağıtım noktaları ve "görüntüleyici" tür yetkisi artık erişim sağlamaz. Dökümanı yalnızca
oluşturan, adıyla eklenenler, türde çalışan yetkililer (yazar, inceleyen, onaylayan) ve yöneticiler görür. Okundu
bildirimi de yalnızca bu kişilerden istenir.

**Yönetim:** Erişimi dökümanı oluşturan, türün onaylayanı ve yöneticiler yönetir. Listeyi ayrıca dökümanı düzenleyebilenler görür.
Listede her kişinin nedeni yazar (oluşturan, yönetici rolü, tür yetkisi, dağıtım noktası, dökümana özel).

## İndirme ve görüntüleme
Dosya bağlantısı ekrana verilmez. Her indirme `document/{id}/file` adresinden geçer: kişi o revizyonun dosyasını görebiliyor mu
bakılır (yürürlükteki dosyayı dökümanı görenler, bekleyen revizyonun dosyasını onu gönderen/inceleyen/onaylayanlar, eski
revizyonları dökümanı yönetenler alır), indirme kayda geçer.

## Yazdırma (kontrollü kopya)
Yalnızca yürürlükteki revizyon ve iptal edilmemiş döküman yazdırılır. PDF ve görsel dosyalar yazdırma ekranında açılır; her sayfaya
"KONTROLLÜ KOPYA · kod · revizyon · yazdıran · tarih" damgası, "yalnızca yazdırıldığı tarihte geçerlidir" notu ve filigran eklenir.
Word/Excel gibi dosyalar tarayıcıda sayfalanamadığı için bu ekranda açılmaz; indirip yazdırılır (damgasız).
Yazdırma, tarayıcı yazdırmayı başlattığı anda (düğme ya da Ctrl+P) kayda geçer. Damga tarayıcıda eklenir; dosyayı indirip
doğrudan yazdıran kişi bundan geçebilir, bu yüzden indirme de ayrıca kaydedilir.

## Erişim kaydı
Aksiyonlar sayfası (işlem türüne göre süzülebilir): görüntülendi (aynı kişi aynı dökümanı 10 dakika içinde tekrar açarsa tek kayıt),
dosya indirildi, yazdırıldı, erişim verildi/kaldırıldı, kısıt değişti. Kayıtları kişi yalnızca görebildiği dökümanlar için görür.

## Kalite formuna eklenen dökümanlar
Kalite formuna prosedür/talimat olarak eklenen her döküman için "Kimler açabilir" seçilir (form → Bilgileri Düzenle):

| Seçim | Kim açar |
|---|---|
| **Forma erişimi olan herkes** (varsayılan) | Kalite noktasında o formu dolduran herkes. Dökümanın kendi erişim kuralları (kısıtlı olsa bile) uygulanmaz. |
| **Dökümanın kendi yetkileri** | Yalnızca dökümanı görmeye yetkili olanlar: tür yetkilileri, dağıtım noktası üyeleri, dökümana özel eklenenler. Kısıtlı dökümanda yalnızca adı geçenler. |
| **Özel liste** | Yalnızca seçilen kişiler ve roller (ör. usta başları, üretim mühendisleri). En az bir kişi ya da rol seçilmelidir. |

Sistem Yöneticisi ve Kalite Yöneticisi hepsini her zaman açar. Yetkisi olmayan operatör terminalde o prosedürün yerine kilitli bir
sekme görür (dökümanın adı/kodu gösterilmez); sunucu da dosyayı vermez. Terminalden açılan ve indirilen her prosedür dökümanın
erişim kaydına "kalite formu" bilgisiyle yazılır (aynı kişinin 10 dakika içindeki tekrar açışı tek kayıt).
Forma yeni bir döküman ekleyen kişi, o dökümanı kendisi de görebiliyor olmalıdır; aksi hâlde kapalı bir döküman forma eklenerek
herkese açılabilirdi.
