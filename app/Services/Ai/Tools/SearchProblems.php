<?php

namespace App\Services\Ai\Tools;

use App\Models\Problem;
use Illuminate\Contracts\JsonSchema\JsonSchema;

class SearchProblems extends AiTool
{
    public static function key(): string
    {
        return 'search_problems';
    }

    public static function label(): string
    {
        return 'Uygunsuzluk ara';
    }

    public static function permission(): array
    {
        return ['problem', 'view'];
    }

    public function description(): string
    {
        return 'Uygunsuzluk (UYG) kayıtlarında başlık, açıklama, ürün adı veya lot numarasına göre arar; en yeni kayıtları döndürür. Benzer önceki uygunsuzlukları bulmak için kullan.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Aranacak kelime(ler): başlık, açıklama, ürün adı veya lot numarası.')->required(),
            'limit' => $schema->integer()->description('En fazla kaç kayıt (1-10, varsayılan 5).'),
        ];
    }

    protected function run(array $arguments): string
    {
        $query = trim((string) ($arguments['query'] ?? ''));

        if ($query === '') {
            return 'Aranacak bir kelime verilmedi.';
        }

        $rows = Problem::query()
            ->where(fn ($q) => $q->where('title', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%")
                ->orWhere('product_name', 'like', "%{$query}%")->orWhere('lot_number', 'like', "%{$query}%"))
            ->latest('id')->limit($this->limit($arguments))->get();

        if ($rows->isEmpty()) {
            return "\"{$query}\" için uygunsuzluk kaydı bulunamadı.";
        }

        return $rows->map(fn (Problem $p) => "- {$p->code} | {$p->title} | durum: ".($p->status->value ?? $p->status)
            .' | önem: '.($p->severity->value ?? $p->severity)
            .($p->product_name ? " | ürün: {$p->product_name}" : '').($p->lot_number ? " | lot: {$p->lot_number}" : '')
            .' | tarih: '.($p->detected_date?->toDateString() ?? '-').'. '.$this->clip($p->description))->implode("\n");
    }
}
