<?php

namespace App\Console\Commands;

use App\Services\Ai\Local\LocalModelDownloader;
use Illuminate\Console\Command;

/** Runs in a detached process started from the AI services page; progress goes to the cache. */
class PullLocalModel extends Command
{
    protected $signature = 'ai:pull-model {model : Katalogdaki model adı veya Hugging Face deposu (kullanıcı/depo[:Q4_K_M])}';

    protected $description = 'Bir GGUF modelini Hugging Face\'ten yerel model klasörüne indirir';

    public function handle(LocalModelDownloader $downloader): int
    {
        $spec = (string) $this->argument('model');
        if (! LocalModelDownloader::isValidSpec($spec)) {
            $this->error('Geçersiz model adı.');

            return self::FAILURE;
        }

        register_shutdown_function(function () use ($downloader, $spec): void {
            try {
                $downloader->failIfUnfinished($spec, 'İndirme beklenmedik şekilde durdu: '.(error_get_last()['message'] ?? 'bilinmeyen hata').' Yeniden denerseniz kaldığı yerden devam eder.');
            } catch (\Throwable) {
            }
        });

        $downloader->pull($spec);

        return ($downloader->states()[$spec]['status'] ?? null) === 'done' ? self::SUCCESS : self::FAILURE;
    }
}
