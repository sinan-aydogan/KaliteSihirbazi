# Windows'ta yerel model motoru (llama.cpp)

Yerel (dahili) modeller, **llama.cpp**'nin `llama-server` programıyla çalışır. Uygulama bu programı kendisi başlatır ve durdurur; Ollama veya başka bir yazılım gerekmez. Linux ve macOS'ta motor tek tıkla kurulur. Windows'ta da aynı düğme çalışır; ekran kartınızı kullanmak istiyorsanız motoru elle kurmanız gerekir. İki yolu da aşağıda bulacaksınız.

> Bu sayfa yalnızca **Windows** içindir. Docker kullanıyorsanız (Linux imajı) hiçbir şey yapmanız gerekmez.

## Gereksinimler

- Windows 10 (sürüm 1803 veya yeni) ya da Windows 11, 64 bit.
- PowerShell 5 ve `tar.exe`: ikisi de Windows 10/11 ile birlikte gelir. Kontrol: komut satırında `tar --version` ve `powershell -Command "$PSVersionTable.PSVersion"`.
- PHP'nin `proc_open` ve `exec` işlevleri `php.ini` içindeki `disable_functions` listesinde **kapalı olmamalı**.
- Sunucunun `huggingface.co` ve `github.com` adreslerine internet erişimi olmalı (yalnızca indirirken).
- Disk: motor ~30 MB, her model 2–6 GB. Bellek: 3B model için ~4 GB, 7–8B model için ~8 GB boş RAM.

## Yol 1: Otomatik kurulum (CPU)

1. **Ayarlar > AI Servisleri**'nde sağlayıcı olarak **Yerel (dahili modeller)** seçerek bir servis oluşturun.
2. Listede o servisin **Yerel Modelleri Yönet** düğmesine basın.
3. **Model motoru** bölümünde **Motoru indir**'e basın. Uygulama llama.cpp'nin resmi sürümünü (CPU, ~28 MB) GitHub'dan indirip açar.
4. Aşağıdan bir model seçip **İndir**'e basın.

Bu yol ekran kartını **kullanmaz**; yanıtlar işlemcide üretilir. 7–8B modellerde bir aday analizi birkaç dakika sürebilir. Daha hızlısı için aşağıdaki GPU kurulumunu kullanın.

## Yol 2: Elle kurulum (ekran kartı veya internetsiz sunucu)

### 1. Doğru paketi seçin

Paketleri <https://github.com/ggml-org/llama.cpp/releases> sayfasında, en son sürümün **Assets** bölümünde bulursunuz. Adı `llama-bXXXX-bin-win-...-x64.zip` biçimindedir.

| Donanımınız | İndirilecek paket |
|---|---|
| Ekran kartı yok / emin değilim | `win-cpu-x64` |
| NVIDIA, AMD veya Intel ekran kartı (en kolayı) | `win-vulkan-x64` |
| NVIDIA (en hızlısı) | `win-cuda-12.4-x64` veya `win-cuda-13.5-x64` **ve** aynı sürümün `cudart-llama-bin-win-cuda-...-x64.zip` dosyası |
| AMD (ROCm destekli kartlar) | `win-rocm-...-x64` |
| Intel Arc / Iris | `win-sycl-x64` veya `win-vulkan-x64` |
| ARM işlemcili Windows | `win-cpu-arm64` |

NVIDIA'da hangi CUDA sürümünü seçeceğinizi bilmiyorsanız `win-vulkan-x64` ile başlayın; her kartta çalışır.

### 2. Klasöre açın

1. Zip dosyasını örneğin `C:\llama.cpp\` klasörüne açın. `llama-server.exe` ve yanındaki `.dll` dosyaları **aynı klasörde** durmalıdır.
2. CUDA paketini seçtiyseniz `cudart-...zip` içindekileri de **aynı klasöre** açın.
3. Klasör yolunda mümkünse boşluk ve Türkçe karakter olmasın.

### 3. Çalıştığını denetleyin

Komut satırında:

```
C:\llama.cpp\llama-server.exe --version
```

Sürüm bilgisi görüyorsanız tamamdır. "VCRUNTIME140.dll bulunamadı" gibi bir hata alırsanız Microsoft'un **Visual C++ Redistributable (x64)** paketini kurun.

### 4. Uygulamaya yolu bildirin

Uygulamanın `.env` dosyasına ekleyin (yolda **ileri eğik çizgi** kullanın):

```
LOCAL_AI_BINARY="C:/llama.cpp/llama-server.exe"
```

Sonra yapılandırma önbelleğini temizleyip sunucuyu/PHP işlemini yeniden başlatın:

```
php artisan config:clear
```

IIS, Apache veya `php-fpm` kullanıyorsanız ilgili servisi de yeniden başlatın. **Yerel Modelleri Yönet** penceresinde motor artık "kurulu" görünür; **Motoru indir**'e basmanız gerekmez.

## Ayarlar (`.env`)

Hepsi isteğe bağlıdır.

| Değişken | Anlamı | Varsayılan |
|---|---|---|
| `LOCAL_AI_BINARY` | Hazır `llama-server.exe` yolu | (uygulama kendi indirdiğini kullanır) |
| `LOCAL_AI_MODELS_PATH` | Modellerin saklandığı klasör | `storage/app/ai/models` |
| `LOCAL_AI_ENGINE_PATH` | Motorun indirildiği klasör | `storage/app/ai/engine` |
| `LOCAL_AI_PORT` | Motorun dinlediği port (yalnızca `127.0.0.1`) | `8188` |
| `LOCAL_AI_CONTEXT` | Bağlam penceresi (token). Büyütmek RAM'i artırır | `8192` |
| `LOCAL_AI_STARTUP_TIMEOUT` | Modelin yüklenmesi için beklenecek saniye | `180` |
| `HF_TOKEN` | Yalnızca giriş/lisans isteyen Hugging Face modelleri için | (yok) |

Modeller büyük olduğundan başka bir diske almak isterseniz: `LOCAL_AI_MODELS_PATH="D:/ai-modelleri"`.

## Güvenlik ve ağ

- Motor yalnızca **`127.0.0.1`** adresini dinler; ağdan veya internetten erişilemez. Bağlantılar bu bilgisayarın içinde kalır, aday verileri dışarı çıkmaz.
- Windows Güvenlik Duvarı genellikle bir uyarı göstermez (yalnızca yerel adres). Gösterirse **İptal** deyin; izin vermeniz gerekmez.
- Antivirüs, indirilen `llama-server.exe` veya `.gguf` dosyalarını karantinaya alabilir. Motor ve model klasörlerini antivirüs istisnalarına ekleyin.

## Sorun giderme

**"Yerel model motoru kurulu değil"**
`LOCAL_AI_BINARY` yolunu, `.env` değişikliğinden sonra `php artisan config:clear` çalıştırdığınızı ve dosyanın gerçekten orada olduğunu kontrol edin.

**"Yerel model motoru başlayamadı: ..."**
Mesajın devamı motorun kendi hata metnidir. Tamamı şu dosyalardadır: `storage\app\ai\engine\server.log` ve `server.log.err`. Sık nedenler:
- Port başka bir programda kullanılıyor: `.env`'e başka bir `LOCAL_AI_PORT` verin.
- Bellek yetersiz: daha küçük bir model seçin veya `LOCAL_AI_CONTEXT=4096` yapın.
- Eksik DLL: CUDA paketinde `cudart` dosyalarını aynı klasöre açtınız mı?

**"Yerel model motoru zamanında hazır olmadı"**
Model diskten belleğe yüklenirken süre doldu (yavaş disk, büyük model). `LOCAL_AI_STARTUP_TIMEOUT=300` deneyin ya da daha küçük model seçin.

**İndirme "yanıt vermiyor" diyor**
İndirme arka plandaki ayrı bir PHP işlemiyle yapılır. `php.exe`'nin PATH'te olduğundan ve sunucu kullanıcısının `storage` klasörüne yazabildiğinden emin olun. Kesilen indirme yeniden başlatılınca **kaldığı yerden devam eder**.

**Motor kendiliğinden kapanmıyor, bellek dolu**
Motor, bir analiz istendiğinde başlar ve açık kalır. **Yerel Modelleri Yönet** penceresindeki **Motoru durdur** düğmesi belleği boşaltır; bir sonraki analizde yeniden başlar.

## Bu yolu denemeden önce bilmeniz gerekenler

Windows desteği Linux'taki akışın karşılığı olarak yazıldı: işlemler PowerShell ile başlatılıp `tasklist`/`taskkill` ile denetlenir. Bir adımda beklenmedik davranış görürseniz yukarıdaki günlük dosyalarının içeriğini destek talebine ekleyin.
