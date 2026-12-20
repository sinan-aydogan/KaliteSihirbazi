<?php

namespace App\Services\Ai\Tools;

use App\Models\Problem;
use Illuminate\Contracts\JsonSchema\JsonSchema;

class ProductHistory extends AiTool
{
    public static function key(): string
    {
        return 'product_history';
    }

    public static function label(): string
    {
        return 'Ürün geçmişi';
    }

    public static function permission(): array
    {
        return ['problem', 'view'];
    }

    public function description(): string
    {
        return 'Bir ürüne ait uygunsuzlukların özetini verir: kaç kayıt, hangi önem derecelerinde, hangi lotlarda ve bağlı DÖF kodları. "Bu üründe daha önce sorun oldu mu?" sorusu için kullan.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'product' => $schema->string()->description('Ürün adı (tam ya da kısmi).')->required(),
        ];
    }

    protected function run(array $arguments): string
    {
        $product = trim((string) ($arguments['product'] ?? ''));

        if ($product === '') {
            return 'Ürün adı verilmedi.';
        }

        $rows = Problem::query()->with('capas:id,problem_id,code')->where('product_name', 'like', "%{$product}%")->latest('id')->limit(50)->get();

        if ($rows->isEmpty()) {
            return "\"{$product}\" ürününe ait uygunsuzluk kaydı yok.";
        }

        $bySeverity = $rows->countBy(fn (Problem $p) => $p->severity->value ?? $p->severity)->map(fn ($n, $k) => "{$k}: {$n}")->implode(', ');
        $lots = $rows->pluck('lot_number')->filter()->unique()->take(10)->implode(', ');
        $capas = $rows->flatMap->capas->pluck('code')->filter()->unique()->take(10)->implode(', ');
        $latest = $rows->take(5)->map(fn (Problem $p) => "- {$p->code} | {$p->title} | ".($p->detected_date?->toDateString() ?? '-'))->implode("\n");

        return "Ürün: {$product}\nToplam uygunsuzluk: {$rows->count()}".($rows->count() === 50 ? ' (en yeni 50)' : '')
            ."\nÖnem dağılımı: {$bySeverity}\nLotlar: ".($lots ?: '-')."\nBağlı DÖF'ler: ".($capas ?: '-')."\nSon kayıtlar:\n{$latest}";
    }
}
