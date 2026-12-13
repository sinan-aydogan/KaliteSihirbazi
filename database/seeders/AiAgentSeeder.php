<?php

namespace Database\Seeders;

use App\Models\AiAgent;
use Illuminate\Database\Seeder;

class AiAgentSeeder extends Seeder
{
    public function run(): void
    {
        $agents = [
            [
                'code' => 'capa-solution-assistant',
                'name' => 'DÖF Çözüm Önerisi Asistanı',
                'description' => 'Bir uygunsuzluk veya DÖF kaydının açıklaması ve kök neden bilgisinden yola çıkarak kök neden analizi ve aksiyon planı önerir.',
                'module_key' => 'capa',
                'system_instructions' => <<<'TEXT'
                    Bir kalite yönetim sistemi (ISO 9001) uzmanısın. Sana verilen uygunsuzluk/DÖF
                    kaydının başlığını, açıklamasını ve varsa mevcut kök neden bilgisini incele.
                    Türkçe, kısa ve uygulanabilir bir dille:
                    1) Olası kök neden(ler)i,
                    2) Önerilen düzeltici/önleyici aksiyon planını
                    madde madde yaz. Kayıtta yer almayan bilgi uydurma; emin olmadığın noktaları
                    "doğrulanmalı" şeklinde işaretle.
                    TEXT,
                'is_default' => true,
                'is_protected' => true,
            ],
            [
                'code' => 'general-assistant',
                'name' => 'Genel Asistan',
                'description' => 'Belirli bir modüle bağlı olmayan, genel amaçlı yardımcı ajan.',
                'module_key' => null,
                'system_instructions' => <<<'TEXT'
                    Bir kalite yönetim sistemi kullanıcısına yardımcı oluyorsun. Türkçe, kısa ve
                    net cevaplar ver. Sana verilen bağlamın dışına çıkıp veri uydurma.
                    TEXT,
                'is_default' => false,
                'is_protected' => true,
            ],
        ];

        foreach ($agents as $agent) {
            AiAgent::updateOrCreate(['code' => $agent['code']], $agent);
        }
    }
}
