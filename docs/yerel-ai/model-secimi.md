# Yerel model seçim rehberi

Bu rehber, **Yerel Modelleri Yönet** penceresindeki önerilen listeden hangisini seçeceğinizi ve Hugging Face'ten kendi modelinizi indirirken nelere bakmanız gerektiğini anlatır.

## Kısa özet

Aday analizi gibi Türkçe ve uzun metinli işler için:

1. **Dosya türü GGUF olmalı.** Ham modeller (`safetensors`) çalışmaz.
2. **Adında `Instruct` (veya `Chat`, `it`) geçmeli.** Temel (base) modeller talimat izlemez.
3. **7B–8B** ile başlayın; 3B Türkçede ve uzun CV'lerde zayıf kalır.
4. **Q4_K_M** kuantizasyonunu seçin: boyut ve kalite dengesinin en iyi olduğu noktadır.
5. Modelin **RAM** ihtiyacını karşıladığınızdan emin olun (7–8B için ~8 GB boş bellek).

Hangisini seçeceğinizi bilmiyorsanız: **Qwen 2.5 7B Instruct (Q4_K_M)** veya **Llama 3.1 8B Instruct (Q4_K_M)**.

## GGUF nedir, ham model neden olmaz?

Hugging Face'teki çoğu model sayfası, eğitim çerçevelerinin kullandığı **ham ağırlıklar** (`.safetensors`, `.bin`) içerir. Bunlar çok büyüktür (7B için ~15 GB) ve yerel motor onları çalıştıramaz.

Yerel motor (llama.cpp) yalnızca **GGUF** biçimini çalıştırır: modelin sıkıştırılmış, tek dosyalık halidir. Çoğu popüler modelin GGUF sürümünü başka biri ya da modeli yayınlayan kurum ayrıca yayınlar.

**Elinizdeki model ham ise GGUF sürümünü nasıl bulursunuz?**

1. Hugging Face'te arama kutusuna model adını ve `GGUF` yazın, ör. `Qwen2.5 7B Instruct GGUF`.
2. Güvenilir yayıncıları tercih edin: modeli yapan kurumun kendi `...-GGUF` deposu (ör. `Qwen/...-GGUF`), `bartowski`, `unsloth`, `lmstudio-community`.
3. Deponun **Files** sekmesinde `.gguf` uzantılı dosyalar görmelisiniz.

Bağlantıyı yapıştırdığınızda uygulama bunu sizin yerinize kontrol eder; ham bir depo yapıştırırsanız nedenini söyler ve arama bağlantısı verir.

## Instruct mi, base mi?

| Tür | Adında | Ne yapar |
|---|---|---|
| **Instruct / Chat** | `Instruct`, `Chat`, `-it` | Talimatı izler, soruya yanıt verir. **Bunu seçin.** |
| Base (temel) | ek bir şey yok | Verilen metni sadece devam ettirir; ajan talimatlarını izlemez, saçma yanıtlar verebilir. |

## Boyut ve bellek

Parametre sayısı (3B, 7B, 8B...) modelin ne kadar "büyük" olduğunu gösterir. Büyük model genelde daha iyi anlar, daha yavaş çalışır ve daha çok bellek ister.

| Boyut | Boş RAM | Türkçe ve CV analizi | Önerilen kullanım |
|---|---|---|---|
| 3B | ~4 GB | Sınırlı; kısa metinlerde idare eder | Eski/zayıf makine, deneme |
| 7B–8B | ~8 GB | Kullanılabilir, dengeli | **Aday analizi için başlangıç** |
| 14B | ~12–16 GB | Belirgin biçimde daha iyi | Güçlü sunucu |
| 30B+ | 24 GB ve üstü | En iyi | Ekran kartlı/çok belleği olan sunucu |

Notlar:

- RAM değerleri modelin dosya boyutu + çalışma payı içindir; işletim sistemi ve uygulama için ayrıca bellek bırakın.
- Ekran kartı yoksa yanıtlar işlemcide üretilir. 7–8B modelde bir analiz birkaç dakika sürebilir; bu normaldir. Hız donanıma çok bağlıdır.
- Bellek yetmezse motor başlamaz ya da sistem yavaşlar. Önce daha küçük bir model deneyin.

## Kuantizasyon (Q4_K_M, Q8_0 ...)

Aynı model, farklı sıkıştırma düzeyleriyle yayınlanır. Sıkıştırma arttıkça dosya küçülür, kalite azalır. Dosya adındaki `Q4_K_M` bunu gösterir.

| Ad | Dosya boyutu (7B için yaklaşık) | Kalite | Ne zaman |
|---|---|---|---|
| `Q8_0` | ~8 GB | Orijinale çok yakın | Bol RAM'iniz varsa |
| `Q6_K` | ~6,3 GB | Çok iyi | Q4'ten biraz daha iyisini isterseniz |
| `Q5_K_M` | ~5,4 GB | İyi | RAM'iniz elveriyorsa |
| **`Q4_K_M`** | **~4,7 GB** | **İyi; en dengeli** | **Çoğu durumda bunu seçin** |
| `Q4_K_S`, `Q4_0` | ~4,3 GB | Biraz daha düşük | Bellek kısıtlıysa |
| `Q3_K_M` | ~3,8 GB | Fark edilir kayıp | Son çare |
| `Q2_K`, `IQ1`, `IQ2` | ~3 GB ve altı | Düşük; yanıtlar bozulabilir | Önerilmez |
| `F16`, `BF16`, `F32` | 14 GB ve üstü | Sıkıştırılmamış | Gerekmez; çok büyük ve yavaş |

## Türkçe için ipuçları

- Modelin **çok dilli** olması gerekir. Qwen 2.5/3, Llama 3.x ve Mistral aileleri Türkçeyi anlar; 7–8B ve üstünde sonuçlar kullanılabilir düzeydedir.
- 3B modeller Türkçede sık hata yapar, özellikle uzun CV'lerde; yalnızca deneme için kullanın.
- Analiz çıktısı yalnızca bir **ön değerlendirmedir**; kararı her zaman insan verir.

## Uygun olmayan modeller

Aşağıdakileri uygulama zaten reddeder:

- **Embedding modelleri** (`nomic-embed`, `bge`, `e5` ...): metin üretmez, vektör üretir.
- **Sınıflandırma, çeviri, konuşma tanıma, görüntü üretimi** gibi sohbet olmayan modeller.
- **Ham depolar** (yalnızca `safetensors`/`bin` içerenler).
- **`mmproj` dosyaları**: görüntü eşleştirme eklentisidir, tek başına model değildir.
- **Parçalı GGUF'lar** (`...-00001-of-00003.gguf`): şimdilik yalnızca tek dosyalı modeller desteklenir. Aynı modelin daha küçük bir kuantizasyonunu ya da başka bir yayıncının tek dosyalı sürümünü seçin.
- **Alt klasörlerde duran GGUF'lar**: yalnızca deponun ana dizinindeki dosyalar kullanılabilir.
- **Erişime kapalı (gated) modeller**: Hugging Face'te giriş yapıp lisansı onaylamayı ve sunucuya `HF_TOKEN` tanımlamayı gerektirir. Mümkünse lisans onayı istemeyen bir sürüm seçin.

Uygulamanın uyardığı ama engellemediği durumlar: temel (base) olabilecek modeller, çok düşük kuantizasyonlar ve çok büyük dosyalar.

## Kendi modelinizi eklemek

**Başka bir Hugging Face modeli** alanına şunlardan birini yapıştırın:

- Model sayfası: `https://huggingface.co/bartowski/Qwen2.5-7B-Instruct-GGUF`
- Belirli bir dosyanın sayfası veya indirme bağlantısı: `.../blob/main/...gguf` ya da `.../resolve/main/...gguf`
- Kısa ad: `bartowski/Qwen2.5-7B-Instruct-GGUF` veya kuantizasyonla `bartowski/Qwen2.5-7B-Instruct-GGUF:Q4_K_M`
- Model sayfasındaki "Use this model" menüsünden kopyaladığınız `ollama run hf.co/...` ya da `llama-server -hf ...` komutu

**Kontrol et**'e basınca uygulama, indirmeden önce şunlara bakar:

1. Bağlantı huggingface.co'ya mı ait? (Başka siteler kabul edilmez.)
2. Depo var mı, erişilebilir mi, lisans onayı istiyor mu?
3. Sohbet/metin üretim modeli mi (embedding vb. değil mi)?
4. İçinde çalıştırılabilir tek dosyalı GGUF var mı, yoksa ham mı?
5. Instruct mu, base mi?
6. Her dosyanın boyutu, kuantizasyonu ve yaklaşık RAM ihtiyacı.

Sonuç temizse bir dosya seçip **İndir**'e basarsınız. Önerilen dosya (genelde Q4_K_M) hazır seçili gelir.

## Lisans ve KVKK

- Her modelin kendi lisansı vardır (Apache 2.0, Llama Community License, Gemma Terms ...). **Ticari kullanım** koşullarını model sayfasından kontrol edin.
- Yerel modeller bu sunucuda çalışır; aday bilgileri ve CV'ler dışarı gönderilmez. İndirme sırasında yalnızca model dosyası gelir, sizin verileriniz gitmez.
- Yine de kişisel veri analizinde KVKK yükümlülükleriniz sürer: analiz yalnızca ön değerlendirmedir, sonuçlar şifreli saklanır ve her çalıştırma denetim kaydına yazılır.

## Sorun giderme

| Belirti | Olası neden ve çözüm |
|---|---|
| Çok yavaş | Ekran kartı yok ve model büyük: daha küçük model veya Q4 kuantizasyon deneyin. GPU kurulumu için Windows rehberine bakın. |
| "Motor zamanında hazır olmadı" | Model belleğe sığmıyor ya da disk yavaş: daha küçük model seçin. |
| Anlamsız / alakasız yanıt | Base model ya da çok düşük kuantizasyon (Q2/Q3): Instruct + Q4_K_M seçin. |
| Türkçe zayıf | 3B model: 7–8B veya daha büyüğüne geçin. |
| Yanıt yarım kalıyor | Bağlam penceresi dolmuş olabilir: `.env`'de `LOCAL_AI_CONTEXT` değerini büyütün (RAM'i artırır). |
| İndirme yarıda kaldı | Yeniden **İndir**'e basın; kaldığı yerden devam eder. |
