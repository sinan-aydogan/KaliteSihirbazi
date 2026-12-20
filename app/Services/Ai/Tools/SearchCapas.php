<?php

namespace App\Services\Ai\Tools;

use App\Models\Capa;
use Illuminate\Contracts\JsonSchema\JsonSchema;

class SearchCapas extends AiTool
{
    public static function key(): string
    {
        return 'search_capas';
    }

    public static function label(): string
    {
        return 'DÖF ara';
    }

    public static function permission(): array
    {
        return ['capa', 'view'];
    }

    public function description(): string
    {
        return 'DÖF (düzeltici/önleyici faaliyet) kayıtlarında başlık, açıklama veya kök neden metnine göre arar. Daha önce benzer sorunlar için hangi kök neden ve çözümün bulunduğunu görmek için kullan.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Aranacak kelime(ler).')->required(),
            'limit' => $schema->integer()->description('En fazla kaç kayıt (1-10, varsayılan 5).'),
        ];
    }

    protected function run(array $arguments): string
    {
        $query = trim((string) ($arguments['query'] ?? ''));

        if ($query === '') {
            return 'Aranacak bir kelime verilmedi.';
        }

        $rows = Capa::query()
            ->where(fn ($q) => $q->where('title', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%")->orWhere('root_cause', 'like', "%{$query}%"))
            ->latest('id')->limit($this->limit($arguments))->get();

        if ($rows->isEmpty()) {
            return "\"{$query}\" için DÖF kaydı bulunamadı.";
        }

        return $rows->map(fn (Capa $c) => "- {$c->code} | {$c->title} | tür: ".($c->type->value ?? $c->type).' | durum: '.($c->status->value ?? $c->status)
            .($c->root_cause ? ' | kök neden: '.$this->clip($c->root_cause, 200) : '').'. '.$this->clip($c->description, 200))->implode("\n");
    }
}
