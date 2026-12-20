# Doküman modülünde yapay zeka

Doküman modülündeki yapay zeka dört işi kolaylaştırır: **taslak yazmak**, **"x yerine şöyle düzelt" talimatıyla revize etmek**, **onaya gönderilen revizyonu kalite kriterlerine göre puanlamak** ve isterseniz **koşulları sağlayan revizyonu otomatik onaylamak**. Hepsinde ilke aynıdır: yapay zeka *öneri* üretir, karar ve sorumluluk insanlarda kalır; otomatik onay yalnızca sizin tanımladığınız kurallar çerçevesinde ve sürekli denetlenebilir biçimde çalışır.

## 1. Kurulum (bir kez)

1. **Ayarlar > AI Servisleri**'nde bir servis tanımlayın (yerel model veya bulut). Doküman metni modele gönderilir; gizli dokümanlar için **yerel** servis önerilir.
2. **Ayarlar > AI Ajanları**'nda dört doküman ajanı hazır gelir. Her birine bir **AI servisi atayın**; atanmayan ajan çalışmaz:
   | Ajan | Ne yapar |
   |---|---|
   | Doküman Yazım Ajanı | Yeni doküman taslağı yazar |
   | Doküman Revizyon Ajanı | Talimata göre hangi ifadenin neyle değişeceğini listeler |
   | Doküman Revizyon Onay Ajanı | Revizyonu kriterlere göre 0-100 puanlar |
   | Doküman Asistanı | Soru yanıtlar, çeviri yapar, "ne değişti" özetini yazar |
3. Yetkiler: roller ekranında **Doküman Kalite Kriterleri** ve **Doküman Otomatik Onay Kuralları** modülleri eklenir.

> Küçük modeller (3B) uzun ve karmaşık dokümanlarda zayıf kalır. Puanlama ve düzeltme için 7-8B bir model önerilir; ilk haftalarda sonuçları kendi kararlarınızla karşılaştırın.

## 2. Taslak yazdırma

**Doküman > Yeni Ekle** formunda ad, tür ve bölümü seçin; **"Yapay zekayla hazırla"** kutusuna dokümanın amacını ve içermesi gerekenleri yazın. Ajan, aynı türdeki **onaylı dokümanlarınızın yapısını ve üslubunu** örnek alarak taslağı yazar (canlı akar), siz düzenlersiniz. Dosya seçmeden kaydederseniz taslak **.docx** olarak ilk revizyonun dosyası olur ve revizyon "YZ destekli" etiketi taşır.

* Bilmediği ayrıntıları uydurmaz; `[DOLDURULACAK: …]` yazar. Bunları doldurun.
* Taslak da diğer dokümanlar gibi inceleme ve onaydan geçer.

## 3. Talimatla revizyon ("x yerine şöyle düzelt")

Dokümanın ekranında **Yapay Zeka Asistanı > Talimatla düzelt**: "Kalibrasyon sıklığını yılda bir yerine altı ayda bir yap" gibi bir talimat yazın.

1. Ajan, **bul → yerine yaz → gerekçe** biçiminde değişiklik listesi çıkarır.
2. Sistem her değişikliği dokümanın metniyle sınar: aranan ifade metinde **tam bir kez** geçmiyorsa "uygulanamaz" olarak işaretler; tahmin yürütmez.
3. Kabul ettiklerinizi işaretleyin; **yeni revizyon taslağı** oluşur. Nedeni ve değişiklik listesi revizyon açıklamasına yazılır.

**Sınır:** Yeni dosya metinden yeniden yazılan bir .docx'tir; özgün biçimlendirme (tablolar, görseller, yazı tipleri, üst/alt bilgi) korunmaz. Biçimi önemli dokümanlarda listeyi öneri olarak kullanıp değişikliği kendi dosyanıza elle işleyin. Uzun dokümanlarda yalnızca talimatla ilgili bölümler modele gösterilir.

## 4. Kalite kriterleri ve puanlama

**Doküman Ayarları > Kalite Kriterleri**: doküman türüne bağlı bir **kriter seti** tanımlayın (örnek bir set tek tıkla eklenir).

* Her kriter: ad, yapay zekaya açıklama (neye bakacak), **ağırlık (1-10)**, isteğe bağlı **zorunlu** (+ alt sınır).
* Set: **geçme puanı**. Toplam puan, kriter puanlarının ağırlıklı ortalamasıdır; **hesabı yapay zeka değil sistem yapar**. Zorunlu kriter alt sınırın altındaysa toplam yüksek olsa da doküman geçmez.
* Kriterler değişince setin **sürümü** artar; her puan kartı hangi sürümle puanlandığını ve kriter metinlerini saklar.

Bir revizyon **incelemeye gönderildiğinde** (kriter seti varsa) arka planda puanlanır. Dokümanın ekranındaki **Yapay Zeka Değerlendirmesi** kutusunda: toplam puan, kriter bazında puan ve gerekçe, **kritik bulgular**, benzer mevcut dokümanlar (çelişki/mükerrerlik uyarısı), önceki sürüme göre değişim oranı görünür. Benzerlik iki ölçüyle bulunur: sözcük örtüşmesi (her zaman) ve — bir gömme (embedding) servisi varsa — **anlamca** karşılaştırma (aynı şey başka sözlerle yazılmış mı). Anlamca yakın bölümler ajana gösterilir; farklı süre, farklı sorumlu gibi çelişkileri o yakalar. Not: anlamca benzerlik "aynı" ile "çelişen"i ayıramaz (yalnızca rakamı farklı iki cümle çok yüksek benzerlik verir); bu yüzden yüksek benzerlik otomatik onayı durdurur ve karar insana kalır. Onaylanan her sürümün bölüm vektörleri saklanır; gömme servisi yoksa yalnızca sözcük ölçüsü kullanılır.

**Yeniden değerlendir** düğmesiyle istediğiniz zaman (yürürlükteki bir revizyon için de) yeniden puanlatabilirsiniz.

Puan tek başına bir karar değildir: inceleyen ve onaylayan kişi puanı görür ve kararı kendisi verir.

## 5. Otomatik onay kuralları

**Doküman Ayarları > Otomatik Onay Kuralları**. Bir kural seti: hangi doküman tipi, hangi kriter seti, hangi mod.

* **Yalnızca öneri:** puan inceleyene gösterilir, onayı insan verir. (İlk haftalar için önerilir.)
* **Otomatik onay:** aşağıdaki koşulların **hepsi** sağlanırsa sistem revizyonu onaylayıp yayınlar:
  - toplam puan ≥ belirlenen en az puan; zorunlu kriterler alt sınırın üzerinde;
  - kritik bulgu sayısı ≤ izin verilen (önerilen 0);
  - dokümanın **tamamı** değerlendirilmiş (çok uzunsa otomatik onay yok);
  - mevcut bir dokümanın neredeyse kopyası değil;
  - ilk sürüm değil (isteğe bağlı), değişiklik oranı sınırın altında (isteğe bağlı), yeterli sayıda insan onay geçmişi var (isteğe bağlı);
  - günlük otomatik onay sınırı aşılmamış;
  - değerlendirme servisi kurum içi (ya da açıkça izin verilmiş);
  - doküman onaylarında **elektronik imza zorunlu değil** ve tipin **onaylayıcısı tanımlı**.
* Biri bile sağlanmazsa revizyon **normal insan incelemesine** gider; ekranda hangi koşulun neden sağlanmadığı listelenir ("Karar neden böyle?").
* İsteğe bağlı **iade sınırı:** puan bu değerin altına düşerse revizyon gerekçesiyle yazara iade edilir.

### Güvenlik ve geri alma

* **Acil durdurma:** kural sayfasındaki *Otomatik onay* anahtarı. **Varsayılan KAPALI**. Kapalıyken yapay zeka yalnızca puan üretir; hiçbir revizyon otomatik onaylanmaz veya iade edilmez.
* Sistemin onayladığı revizyon **"YZ onaylı"** etiketi taşır, etkinlik kaydında kişi yerine yapay zeka olarak görünür.
* Doküman tipinin **onaylayıcısı**, gerekçe yazarak onayı **geri alabilir**: revizyon reddedilir, bir önceki onaylı revizyon yeniden yürürlüğe girer.
* Bu özelliği yalnızca **düşük riskli doküman tiplerinde** (talimat, form gibi) açmanız; yasal/güvenlik açısından kritik dokümanları kapsam dışı bırakmanız önerilir.

## 6. Diğer araçlar

* **Soru sor:** yanıt yalnızca dokümanın metnine dayanır; metinde yoksa bunu söyler.
* **Çevir:** Türkçe ↔ İngilizce, bölüm bölüm; .docx olarak indirilebilir.
* **Ne değişti?:** önceki sürümle farkı sahadaki çalışan için sade bir dille özetler; özet revizyonla birlikte saklanır ve revizyon listesinde görünür.

## Bilinen sınırlar

* Taranmış (görüntü) PDF ve eski `.doc` dosyalarından metin okunamaz; bu revizyonlar puanlanamaz.
* Yapay zeka hata yapabilir; puanların ve önerilerin sizin kararlarınızla tutarlılığını düzenli izleyin (otomatik onay/iade/geri alma sayıları kural sayfasında görünür).
* Standart madde eşleme için kurumun standart maddeleri sistemde tutulmadığından, ilgili maddeleri kriter açıklamasına yazarak kullanın.


## Bildirimler

Doküman iş akışı ilgililere bildirim (uygulama içi + e-posta) gönderir: incelemeye gönderilince türün **inceleyicilerine**, inceleme geçilince **onaylayıcılara**, onaylanınca veya reddedilince **yazara** (kararı veren kişi ya da "Yapay Zeka Onay Ajanı" belirtilir, ret gerekçesiyle), yapay zekanın onayı geri alınınca yine yazara. İşlemi yapan kişi kendi işlemi için bildirim almaz. Bildirim gönderilemezse iş akışı etkilenmez.
