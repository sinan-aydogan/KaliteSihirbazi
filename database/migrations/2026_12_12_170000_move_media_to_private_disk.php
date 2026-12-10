<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Uploaded files were readable without signing in under /storage. Moves them
 * to the private disk; the logo and the login background stay public. Each
 * file is moved and recorded on its own, so an interrupted run can be
 * repeated, and a file that cannot be moved keeps working where it is.
 */
return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        $this->move('public', 'private_media');
    }

    public function down(): void
    {
        $this->move('private_media', 'public');
    }

    private function move(string $from, string $to): void
    {
        $source = Storage::disk($from);
        $target = Storage::disk($to);

        $rows = DB::table('media')->where('disk', $from)->where('model_type', '!=', (new Setting)->getMorphClass())->orderBy('id')->get(['id', 'conversions_disk']);
        foreach ($rows as $row) {
            $old = $source->path((string) $row->id);
            $new = $target->path((string) $row->id);
            if (is_dir($old)) {
                File::ensureDirectoryExists(dirname($new));
                if (is_dir($new) || ! @rename($old, $new)) {
                    Log::warning("Media {$row->id} could not be moved to {$to}.");

                    continue;
                }
            }
            DB::table('media')->where('id', $row->id)->update([
                'disk' => $to,
                'conversions_disk' => $row->conversions_disk === $from ? $to : $row->conversions_disk,
            ]);
        }
    }
};
