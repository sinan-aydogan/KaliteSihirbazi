<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Support\Audit\AuditContext;
use Illuminate\Validation\ValidationException;

/**
 * Moves an agent between installations as a JSON file: its instructions, settings, memory and knowledge
 * base. The file never carries what belongs to one installation: the service (and so any key or
 * address), backups, who may run it, the unsaved draft, or who made it. The ready-made agents of
 * DefaultAgentCatalog go through the same path, as templates.
 */
class AgentTransfer
{
    public const FORMAT = 'kalite-sihirbazi.ai-agent';

    public const VERSION = 1;

    /** Agent columns that travel in the file. */
    private const SETTINGS = ['code', 'name', 'description', 'module_key', 'system_instructions', 'model', 'temperature', 'top_p', 'max_tokens', 'mask_personal_data', 'mask_rules', 'local_only', 'output_schema', 'tools'];

    /** @return array<string, mixed> */
    public function export(AiAgent $agent): array
    {
        $agent->loadMissing('contexts');

        return [
            'format' => self::FORMAT,
            'version' => self::VERSION,
            'exported_at' => now()->toIso8601String(),
            'agent' => $agent->only(self::SETTINGS),
            'contexts' => $agent->contexts->sortBy('sort_order')->map(fn ($c) => ['type' => $c->type, 'title' => $c->title, 'content' => $c->content, 'sort_order' => $c->sort_order, 'is_active' => (bool) $c->is_active])->values()->all(),
        ];
    }

    /** One of the ready-made agents, in the same shape as a parsed file. @return array<string, mixed> */
    public function template(string $code): array
    {
        foreach (DefaultAgentCatalog::DEFINITIONS as $definition) {
            if ($definition['code'] === $code) {
                return $this->normalize(['format' => self::FORMAT, 'version' => self::VERSION, 'agent' => $definition, 'contexts' => []]);
            }
        }

        throw ValidationException::withMessages(['template' => 'Bu şablon bulunamadı.']);
    }

    /**
     * Reads and checks a file's text. Everything wrong is reported in one message to the person, nothing is written.
     *
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    public function parse(string $json): array
    {
        $data = json_decode($json, true);

        if (! is_array($data) || ($data['format'] ?? null) !== self::FORMAT) {
            throw ValidationException::withMessages(['payload' => 'Bu dosya bir Kalite Sihirbazı ajan şablonu değil.']);
        }

        if ((int) ($data['version'] ?? 0) !== self::VERSION) {
            throw ValidationException::withMessages(['payload' => 'Bu şablonun sürümü desteklenmiyor (beklenen: '.self::VERSION.').']);
        }

        return $this->normalize($data);
    }

    /**
     * What the file would do here: the agent and memory it holds, what it clashes with.
     *
     * @param  array<string, mixed>  $normalized
     * @return array<string, mixed>
     */
    public function plan(array $normalized): array
    {
        $code = $normalized['agent']['code'];
        $existing = AiAgent::withTrashed()->where('code', $code)->first();

        return [
            ...$normalized,
            'conflict' => $existing ? ['id' => $existing->id, 'name' => $existing->name, 'trashed' => $existing->trashed(), 'protected' => (bool) $existing->is_protected] : null,
            'suggested_code' => $existing ? $this->freeCode($code) : $code,
        ];
    }

    /**
     * Writes the agent. mode "create": a new agent (under $code when the file's own is taken); "replace": the
     * agent with the same code takes the file's instructions, settings and memory as a new version.
     * An imported agent starts switched off, so it does not silently take over a module's button.
     *
     * @param  array<string, mixed>  $normalized
     *
     * @throws ValidationException
     */
    public function import(array $normalized, string $mode, ?string $code, ?int $providerId, bool $activate, string $source): AiAgent
    {
        $settings = $normalized['agent'];
        $existing = AiAgent::withTrashed()->where('code', $settings['code'])->first();
        $provider = $providerId ? AiProvider::where('is_active', true)->find($providerId) : null;

        if ($providerId && ! $provider) {
            throw ValidationException::withMessages(['ai_provider_id' => 'Seçilen AI servisi bulunamadı.']);
        }

        if ($provider && $settings['local_only'] && ! $provider->runsLocally()) {
            throw ValidationException::withMessages(['ai_provider_id' => 'Bu şablon "yalnızca yerel servis" olarak kilitli; kurum dışı bir servis seçilemez.']);
        }

        if ($mode === 'replace') {
            if (! $existing) {
                throw ValidationException::withMessages(['mode' => 'Üzerine yazılacak ajan bulunamadı.']);
            }

            $agent = $existing;
        } else {
            $code = $code ?: $settings['code'];

            if (AiAgent::withTrashed()->where('code', $code)->exists()) {
                throw ValidationException::withMessages(['code' => 'Bu kodla bir ajan zaten var; başka bir kod yazın ya da üzerine yazmayı seçin.']);
            }

            $agent = null;
        }

        $result = AuditContext::withoutAuditing(fn () => AiAgent::withoutVersioning(function () use ($agent, $settings, $normalized, $code, $provider, $activate) {
            $values = array_diff_key($settings, ['code' => 1]) + ($provider ? ['ai_provider_id' => $provider->id] : []);

            if ($agent) {
                $agent->trashed() && $agent->restore();
                $agent->update($values);
                $agent->contexts()->delete();
            } else {
                $agent = AiAgent::create($values + ['code' => $code, 'is_active' => $activate, 'is_default' => false, 'is_protected' => false, 'created_by_id' => auth()->id()]);
            }

            foreach ($normalized['contexts'] as $context) {
                $agent->contexts()->create($context);
            }

            return $agent;
        }));

        $result->snapshot($mode === 'replace' ? 'Şablon içe aktarıldı (üzerine yazıldı)' : 'Şablon içe aktarıldı');

        AuditLog::record($result, 'agent_imported', null, ['mode' => $mode, 'source' => $source, 'code' => $result->code, 'contexts' => count($normalized['contexts'])]);

        return $result;
    }

    /** A code nobody uses yet: the given one with -2, -3 ... @return string */
    public function freeCode(string $code): string
    {
        for ($i = 2; $i < 1000; $i++) {
            $candidate = mb_substr($code, 0, 240)."-{$i}";

            if (! AiAgent::withTrashed()->where('code', $candidate)->exists()) {
                return $candidate;
            }
        }

        return $code.'-'.bin2hex(random_bytes(3));
    }

    /**
     * Checks every field and keeps only the ones that travel; a bad value of an optional setting is dropped
     * with a warning, a bad required one refuses the file.
     *
     * @param  array<string, mixed>  $data
     * @return array{agent: array<string, mixed>, contexts: list<array<string, mixed>>, warnings: list<string>}
     */
    private function normalize(array $data): array
    {
        $in = (array) ($data['agent'] ?? []);
        $errors = [];
        $warnings = [];

        $code = (string) ($in['code'] ?? '');
        if ($code === '' || mb_strlen($code) > 240 || ! preg_match('/^[A-Za-z0-9_-]+$/', $code)) {
            $errors[] = 'Ajan kodu geçersiz (harf, rakam, "-" ve "_" kullanılabilir).';
        }

        $name = trim((string) ($in['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 255) {
            $errors[] = 'Ajan adı boş olamaz (en çok 255 karakter).';
        }

        $instructions = (string) ($in['system_instructions'] ?? '');
        if (trim($instructions) === '' || mb_strlen($instructions) > 50000) {
            $errors[] = 'Sistem talimatı boş olamaz (en çok 50.000 karakter).';
        }

        $module = $in['module_key'] ?? null;
        if ($module !== null && ! array_key_exists($module, AiAgent::MODULES)) {
            $warnings[] = "Bu kurulumda \"{$module}\" modülü yok; ajan genel ajan olarak alınır.";
            $module = null;
        }

        $number = function (string $key, float $min, float $max, bool $integer = false) use ($in, &$warnings) {
            $value = $in[$key] ?? null;

            if ($value === null || $value === '') {
                return null;
            }

            if (! is_numeric($value) || $value < $min || $value > $max) {
                $warnings[] = "\"{$key}\" değeri geçersiz olduğu için alınmadı.";

                return null;
            }

            return $integer ? (int) $value : (float) $value;
        };

        $schema = OutputSchema::from($in['output_schema'] ?? null);
        if (! empty($in['output_schema']) && ($schema === null || count($schema->toArray()) < count((array) $in['output_schema']))) {
            $warnings[] = 'Çıktı şemasındaki geçersiz alanlar atlandı.';
        }

        $rules = array_values(array_intersect((array) ($in['mask_rules'] ?? []), array_keys(PersonalDataMasker::RULES)));

        $contexts = [];
        foreach (array_slice((array) ($data['contexts'] ?? []), 0, 100) as $i => $context) {
            $type = $context['type'] ?? null;
            $title = trim((string) ($context['title'] ?? ''));
            $content = (string) ($context['content'] ?? '');

            if (! in_array($type, ['memory', 'knowledge'], true) || $title === '' || mb_strlen($title) > 255 || trim($content) === '' || mb_strlen($content) > 50000) {
                $warnings[] = 'Geçersiz bir hafıza/bilgi kaydı atlandı'.($title !== '' ? ": {$title}" : '').'.';

                continue;
            }

            $contexts[] = ['type' => $type, 'title' => $title, 'content' => $content, 'sort_order' => (int) ($context['sort_order'] ?? $i), 'is_active' => (bool) ($context['is_active'] ?? true)];
        }

        if (count((array) ($data['contexts'] ?? [])) > 100) {
            $warnings[] = 'İlk 100 hafıza/bilgi kaydı alındı, fazlası atlandı.';
        }

        if ($errors) {
            throw ValidationException::withMessages(['payload' => implode(' ', $errors)]);
        }

        return [
            'agent' => [
                'code' => $code,
                'name' => $name,
                'description' => isset($in['description']) ? mb_substr((string) $in['description'], 0, 5000) : null,
                'module_key' => $module,
                'system_instructions' => $instructions,
                'model' => isset($in['model']) && $in['model'] !== '' ? mb_substr((string) $in['model'], 0, 255) : null,
                'temperature' => $number('temperature', 0, 2),
                'top_p' => $number('top_p', 0, 1),
                'max_tokens' => $number('max_tokens', 1, 1000000, true),
                'mask_personal_data' => (bool) ($in['mask_personal_data'] ?? false),
                'mask_rules' => $rules ?: null,
                'local_only' => (bool) ($in['local_only'] ?? false),
                'output_schema' => $schema?->toArray(),
                'tools' => $module === 'job_application' ? null : AiAgent::cleanTools($in['tools'] ?? null),
            ],
            'contexts' => $contexts,
            'warnings' => $warnings,
        ];
    }
}
