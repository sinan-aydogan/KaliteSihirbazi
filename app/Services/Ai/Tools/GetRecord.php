<?php

namespace App\Services\Ai\Tools;

use App\Models\Capa;
use App\Models\Problem;
use App\Support\ModulePermission;
use Illuminate\Contracts\JsonSchema\JsonSchema;

class GetRecord extends AiTool
{
    public static function key(): string
    {
        return 'get_record';
    }

    public static function label(): string
    {
        return 'Kayıt ayrıntısı (kod ile)';
    }

    public static function permission(): array
    {
        // the real check is per record type, below; this is the least that has to be allowed
        return ['problem', 'view'];
    }

    public function description(): string
    {
        return 'Kodu bilinen bir uygunsuzluk (UYG-...) ya da DÖF (DOF-...) kaydının ayrıntısını getirir.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'code' => $schema->string()->description('Kayıt kodu, örn. UYG-0001 veya DOF-0001.')->required(),
        ];
    }

    protected function authorized(): bool
    {
        return ModulePermission::allows($this->user, 'problem', 'view') || ModulePermission::allows($this->user, 'capa', 'view');
    }

    protected function run(array $arguments): string
    {
        $code = trim((string) ($arguments['code'] ?? ''));

        if ($code === '') {
            return 'Kayıt kodu verilmedi.';
        }

        if (ModulePermission::allows($this->user, 'problem', 'view') && $problem = Problem::where('code', $code)->first()) {
            return "{$problem->code} | {$problem->title}\nDurum: ".($problem->status->value ?? $problem->status).' | Önem: '.($problem->severity->value ?? $problem->severity)
                .($problem->product_name ? "\nÜrün: {$problem->product_name}" : '').($problem->lot_number ? " | Lot: {$problem->lot_number}" : '')
                ."\nAçıklama: ".$this->clip($problem->description, 1500).($problem->immediate_action ? "\nAnında alınan önlem: ".$this->clip($problem->immediate_action, 800) : '');
        }

        // a CAPA needs the CAPA permission, which this tool's own permission (problems) does not cover
        if (! ModulePermission::allows($this->user, 'capa', 'view')) {
            return "\"{$code}\" kodlu kayıt bulunamadı veya görüntüleme yetkiniz yok.";
        }

        if ($capa = Capa::where('code', $code)->first()) {
            return "{$capa->code} | {$capa->title}\nTür: ".($capa->type->value ?? $capa->type).' | Durum: '.($capa->status->value ?? $capa->status)
                ."\nAçıklama: ".$this->clip($capa->description, 1500).($capa->root_cause ? "\nKök neden: ".$this->clip($capa->root_cause, 800) : '');
        }

        return "\"{$code}\" kodlu kayıt bulunamadı.";
    }
}
