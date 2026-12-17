<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\Interview;
use App\Models\Setting;
use App\Services\Sms\PhoneNumber;
use App\Services\Sms\SmsManager;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Sends the interview invitation to the candidate over the channel of the
 * chosen invitation method (mail / sms). Methods without a channel (phone
 * call, WhatsApp...) are only recorded. The candidate is not a user, so this
 * cannot go through NotificationService.
 */
class CandidateInvitation
{
    public const SENT = 'sent';

    public const FAILED = 'failed';

    public const SKIPPED = 'skipped';

    /** @return string|null sent | failed | skipped; null when nothing is to be sent */
    public function send(Interview $interview): ?string
    {
        $channel = $interview->invitationMethod?->channel;
        if (! in_array($channel, ['mail', 'sms'], true)) {
            return null;
        }

        $application = $interview->application;
        $text = $this->text($interview);

        try {
            if ($channel === 'mail') {
                if (! $application->email) {
                    return self::SKIPPED;
                }
                Mail::raw($text, fn ($message) => $message
                    ->to($application->email)
                    ->subject('Görüşme Daveti - '.$application->position_applied));

                return self::SENT;
            }

            $phone = PhoneNumber::normalize($application->phone);
            if (! $phone || ! SmsManager::enabled()) {
                return self::SKIPPED;
            }
            app(SmsManager::class)->gateway()->send($phone, Str::limit($text, 300));

            return self::SENT;
        } catch (Throwable $e) {
            report($e);

            return self::FAILED;
        }
    }

    private function text(Interview $interview): string
    {
        $application = $interview->application;
        $company = (string) (Setting::where('code', 'app_name')->value('value') ?: config('app.name'));
        $lines = [
            "Sayın {$application->full_name},",
            "{$company} bünyesindeki {$application->position_applied} pozisyonu başvurunuz için sizi görüşmeye davet ediyoruz.",
        ];
        if ($interview->scheduled_at) {
            $lines[] = 'Tarih / saat: '.$interview->scheduled_at->format('d.m.Y H:i');
        }
        if ($interview->type) {
            $lines[] = 'Görüşme türü: '.$interview->type->name;
        }
        if ($interview->location) {
            $lines[] = 'Yer / bağlantı: '.$interview->location;
        }
        $lines[] = 'Katılımınızı teyit etmenizi rica ederiz.';

        return implode("\n", $lines);
    }
}
