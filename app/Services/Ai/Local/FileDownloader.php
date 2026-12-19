<?php

namespace App\Services\Ai\Local;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Streams a (large) file to disk and resumes where an earlier attempt stopped:
 * the bytes go to "{target}.part" first and the file only gets its real name
 * once it is complete, so a half-downloaded model is never taken for a usable one.
 */
class FileDownloader
{
    /**
     * @param  callable(int $completed, int $total): void  $progress  called about once a second
     * @param  array<string, string>  $headers
     */
    public function download(string $url, string $target, callable $progress, array $headers = []): void
    {
        $partial = $target.'.part';
        $offset = is_file($partial) ? (int) filesize($partial) : 0;

        $request = Http::withHeaders($headers)->timeout(0)->connectTimeout(15)->withOptions(['stream' => true]);
        $response = $offset > 0 ? $request->withHeaders(['Range' => "bytes={$offset}-"])->get($url) : $request->get($url);

        // Range not satisfiable: the .part file is already complete or stale: start over
        if ($response->status() === 416) {
            @unlink($partial);
            $offset = 0;
            $response = Http::withHeaders($headers)->timeout(0)->connectTimeout(15)->withOptions(['stream' => true])->get($url);
        }

        if ($response->failed()) {
            throw new RuntimeException(match ($response->status()) {
                401, 403 => 'Bu dosya erişime kapalı (Hugging Face girişi veya model lisansı onayı gerektiriyor olabilir).',
                404 => 'Dosya Hugging Face üzerinde bulunamadı.',
                default => "İndirme sunucusu hata döndürdü ({$response->status()}).",
            });
        }

        $resumed = $response->status() === 206 && $offset > 0;
        if (! $resumed) {
            $offset = 0;
        }
        $total = $this->totalSize($response, $offset);

        if ($total > 0) {
            $free = @disk_free_space(dirname($target));
            if ($free !== false && $free < ($total - $offset) + 100 * 1048576) {
                throw new RuntimeException('Diskte yeterli boş alan yok ('.round(($total - $offset) / 1073741824, 1).' GB gerekiyor).');
            }
        }

        $handle = fopen($partial, $resumed ? 'ab' : 'wb');
        if ($handle === false) {
            throw new RuntimeException('İndirme dosyası yazılamadı: '.dirname($target));
        }

        $body = $response->toPsrResponse()->getBody();
        $completed = $offset;
        $last = 0.0;
        try {
            while (! $body->eof()) {
                $chunk = $body->read(1048576);
                if ($chunk === '') {
                    continue;
                }
                fwrite($handle, $chunk);
                $completed += strlen($chunk);
                if (microtime(true) - $last >= 1.0) {
                    $last = microtime(true);
                    $progress($completed, $total);
                }
            }
        } finally {
            fclose($handle);
        }

        if ($total > 0 && $completed < $total) {
            throw new RuntimeException('İndirme tamamlanmadan bağlantı kesildi; yeniden denerseniz kaldığı yerden devam eder.');
        }

        $progress($completed, max($total, $completed));
        rename($partial, $target);
    }

    private function totalSize(Response $response, int $offset): int
    {
        if ($offset > 0 && preg_match('#/(\d+)$#', $response->header('Content-Range'), $m) === 1) {
            return (int) $m[1];
        }

        return (int) $response->header('Content-Length') + ($offset > 0 ? $offset : 0);
    }
}
