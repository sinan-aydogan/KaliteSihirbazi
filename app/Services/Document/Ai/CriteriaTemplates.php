<?php

namespace App\Services\Document\Ai;

use App\Models\Document\DocumentCriteriaSet;
use App\Models\User;

/** Ready-made criteria sets, so an organization starts from something reasonable instead of an empty screen. */
class CriteriaTemplates
{
    public const PROCEDURE = 'procedure';

    /** @return array<string, array{name: string, description: string, pass_score: int, criteria: list<array<string, mixed>>}> */
    public static function all(): array
    {
        return [
            self::PROCEDURE => [
                'name' => 'Prosedür / talimat kalitesi (örnek)',
                'description' => 'Prosedür ve talimat türü dokümanların ISO 9001 anlayışıyla yazılıp yazılmadığını kontrol eden örnek kriter seti. Kendi kurumunuza göre değiştirin.',
                'pass_score' => 80,
                'criteria' => [
                    ['name' => 'Amaç ve kapsam', 'weight' => 5, 'is_mandatory' => true, 'min_score' => 60,
                        'description' => 'Dokümanın neden var olduğu, nerede, kime ve hangi durumda uygulanacağı açıkça yazılmış mı?'],
                    ['name' => 'Sorumluluk ve yetkiler', 'weight' => 4, 'is_mandatory' => true, 'min_score' => 50,
                        'description' => 'Her işin kim (rol/birim) tarafından yapılacağı, kimin onaylayacağı belli mi? Sahipsiz adım var mı?'],
                    ['name' => 'Adımların eksiksizliği ve sırası', 'weight' => 5, 'is_mandatory' => false, 'min_score' => 0,
                        'description' => 'İşin başlangıcından sonucuna kadar adımlar mantıklı bir sırada ve boşluksuz anlatılmış mı? Belirsiz ifadeler ("uygun şekilde", "gerekirse") var mı?'],
                    ['name' => 'Kayıtlar ve ilgili dokümanlar', 'weight' => 3, 'is_mandatory' => false, 'min_score' => 0,
                        'description' => 'Tutulacak kayıtlar, formlar ve atıf yapılan diğer dokümanlar belirtilmiş mi?'],
                    ['name' => 'Standart ve mevzuat uyumu', 'weight' => 4, 'is_mandatory' => false, 'min_score' => 0,
                        'description' => 'İlgili standart maddeleri ve yasal gereklilikler ile çelişen veya eksik bırakılan bir nokta var mı?'],
                    ['name' => 'Dil ve anlaşılırlık', 'weight' => 3, 'is_mandatory' => false, 'min_score' => 0,
                        'description' => 'Metin kısa, net ve tutarlı mı? Terimler her yerde aynı anlamda mı kullanılmış? Yazım hataları var mı?'],
                    ['name' => 'Revizyon nedeninin yansıması', 'weight' => 3, 'is_mandatory' => false, 'min_score' => 0,
                        'description' => 'Revizyon nedeni ve açıklamasında belirtilen değişiklikler metne gerçekten yansımış mı, yeni bir çelişki yaratmış mı? İlk sürümde bu kriteri tam puanla.'],
                ],
            ],
        ];
    }

    public static function create(string $key, ?User $by = null): DocumentCriteriaSet
    {
        $template = self::all()[$key] ?? throw new \InvalidArgumentException("Bilinmeyen şablon: {$key}");

        $set = DocumentCriteriaSet::create([
            'name' => $template['name'],
            'description' => $template['description'],
            'pass_score' => $template['pass_score'],
            'created_by' => $by?->id,
        ]);
        $set->syncCriteria($template['criteria']);

        return $set->load('criteria');
    }
}
