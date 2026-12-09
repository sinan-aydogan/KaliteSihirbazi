<?php

namespace App\Console\Commands;

use App\Services\Notification\DueDateReminderService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('qms:scan-due-dates')]
#[Description('Yaklaşan ve geciken vadeler için bildirim gönderir (kalibrasyon, DÖF, risk, eğitim, sertifika, operatör yetkisi, şikayet, tedarikçi değerlendirme, kalite hedefi ölçümü, YGG kararları).')]
class ScanDueDates extends Command
{
    public function handle(DueDateReminderService $reminders): int
    {
        foreach ($reminders->run() as $source => $count) {
            $this->line("{$source}: {$count}");
        }

        return self::SUCCESS;
    }
}
