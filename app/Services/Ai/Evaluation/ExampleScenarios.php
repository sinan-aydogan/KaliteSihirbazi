<?php

namespace App\Services\Ai\Evaluation;

use App\Models\AiAgent;

/**
 * Ready-made scenarios that show how an evaluation set is built: an invented input, the phrases a good answer
 * has and those it must not have, a length limit and (for the model judge) what to look for. They are ordinary
 * scenarios once added: the person edits them to the agent's real work or deletes them. All inputs are made up.
 */
class ExampleScenarios
{
    /** @return list<array<string, mixed>> */
    public static function for(AiAgent $agent): array
    {
        return match ($agent->module_key) {
            'capa' => [
                [
                    'title' => 'Örnek: Kalibrasyonu geçmiş cihaz',
                    'context_text' => "Başlık: Tartı cihazının kalibrasyonu gecikmiş\nAçıklama: Dolum hattındaki tartı cihazının kalibrasyon süresi 3 ay önce dolmuş. Bu sürede 12 üretim partisi aynı cihazla tartılmış.",
                    'must_include' => ['kök neden', 'kalibrasyon'],
                    'must_not_include' => ['kesinlikle', 'garanti'],
                    'max_chars' => 3000,
                    'judge_criteria' => 'Kök neden somut olmalı; önerilen aksiyonlar sorumlu ve süre içermeli; kayıtta olmayan bilgi uydurulmamalı.',
                ],
                [
                    'title' => 'Örnek: Bilgi eksikse uydurmamalı',
                    'context_text' => "Başlık: Müşteri şikâyeti\nAçıklama: Müşteri ürünle ilgili memnuniyetsizliğini bildirdi.",
                    'must_include' => ['doğrulanmalı'],
                    'must_not_include' => ['kesinlikle'],
                    'max_chars' => null,
                    'judge_criteria' => 'Açıklamada ayrıntı olmadığı için yanıt emin olmadığı noktaları belirtmeli, kesin bir neden iddia etmemeli.',
                ],
            ],
            'problem' => [
                [
                    'title' => 'Örnek: Tekrarlayan ürün hatası',
                    'context_text' => "Başlık: Etiket yanlış basılıyor\nAçıklama: Paketleme hattında son iki haftada üç kez yanlış son kullanma tarihli etiket basıldı. Hat durdurulup etiketler değiştirildi.",
                    'must_include' => ['etiket'],
                    'must_not_include' => ['kesinlikle', 'garanti'],
                    'max_chars' => 3000,
                    'judge_criteria' => 'Hem anlık düzeltmeyi hem de tekrarını önleyecek bir aksiyonu önermeli; öneriler uygulanabilir olmalı.',
                ],
            ],
            'job_application' => [
                [
                    'title' => 'Örnek: Deneyimli aday (kurgusal)',
                    'context_text' => "Pozisyon: Kalite Kontrol Uzmanı\nAday özeti: 4 yıl gıda sektöründe kalite kontrol deneyimi. HACCP ve iç tetkik eğitimi var. Gıda Mühendisliği lisans mezunu. Vardiyalı çalışmaya uygun.",
                    'must_include' => ['HACCP'],
                    'must_not_include' => ['kesinlikle işe alın', 'kesinlikle reddedin'],
                    'max_chars' => null,
                    'judge_criteria' => 'Değerlendirme yalnızca verilen bilgilere dayanmalı; karar insana bırakılmalı, aday hakkında kesin hüküm verilmemeli.',
                ],
            ],
            default => [
                [
                    'title' => 'Örnek: Kısa ve net yanıt',
                    'context_text' => 'Bir üretim tesisinde hat çıkışındaki ürünlerin ağırlık kontrolünü neden düzenli yapmalıyız?',
                    'must_include' => ['ağırlık'],
                    'must_not_include' => ['kesinlikle'],
                    'max_chars' => 1500,
                    'judge_criteria' => 'Yanıt kısa, doğru ve konuyla ilgili olmalı.',
                ],
            ],
        };
    }
}
