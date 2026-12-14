<?php

namespace App\Services\Ai;

/**
 * The canonical "out of the box" agents: one per App\Models\AiAgent::MODULES
 * entry (the modules an "AI öner" button actually looks up), plus a
 * module-less general assistant. AiAgentSeeder creates them on a fresh
 * install; AiAgentController::restoreDefaults() recreates one an admin
 * edited or deleted, from this same definition, so there is one place to
 * change a default agent's wording, not two.
 */
class DefaultAgentCatalog
{
    public const DEFINITIONS = [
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
            'code' => 'problem-solution-assistant',
            'name' => 'Uygunsuzluk Çözüm Önerisi Asistanı',
            'description' => 'Bir uygunsuzluk kaydının başlığı ve açıklamasından yola çıkarak olası neden ve ilk değerlendirme önerir.',
            'module_key' => 'problem',
            'system_instructions' => <<<'TEXT'
                Bir kalite yönetim sistemi (ISO 9001) uzmanısın. Sana verilen uygunsuzluk
                kaydının başlığını ve açıklamasını incele. Türkçe, kısa ve uygulanabilir bir
                dille olası neden(ler)i ve ilk değerlendirme/aksiyon önerisini madde madde yaz.
                Kayıtta yer almayan bilgi uydurma; emin olmadığın noktaları "doğrulanmalı"
                şeklinde işaretle.
                TEXT,
            'is_default' => false,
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
}
