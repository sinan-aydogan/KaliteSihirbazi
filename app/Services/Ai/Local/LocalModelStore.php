<?php

namespace App\Services\Ai\Local;

use RuntimeException;

/** The GGUF files on this server's disk (config ai.local.models_path). */
class LocalModelStore
{
    public function directory(): string
    {
        $path = (string) config('ai.local.models_path');
        if (! is_dir($path) && ! @mkdir($path, 0775, true) && ! is_dir($path)) {
            throw new RuntimeException("Model klasörü oluşturulamadı: {$path}");
        }

        return $path;
    }

    public function path(string $id): string
    {
        if (! LocalModelCatalog::isValidId($id)) {
            throw new RuntimeException('Geçersiz model adı.');
        }

        return $this->directory().'/'.LocalModelCatalog::file($id);
    }

    public function partialPath(string $id): string
    {
        return $this->path($id).'.part';
    }

    public function has(string $id): bool
    {
        return LocalModelCatalog::isValidId($id) && is_file($this->path($id));
    }

    /** @return list<array{id: string, size: int}> */
    public function installed(): array
    {
        $models = [];
        foreach (glob($this->directory().'/*.gguf') ?: [] as $file) {
            $models[] = ['id' => basename($file, '.gguf'), 'size' => (int) filesize($file)];
        }
        usort($models, fn (array $a, array $b) => strcmp($a['id'], $b['id']));

        return $models;
    }

    /** @return list<string> */
    public function ids(): array
    {
        return array_column($this->installed(), 'id');
    }

    public function delete(string $id): void
    {
        foreach ([$this->path($id), $this->partialPath($id)] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
