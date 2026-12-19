<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * AI answers and the user's instruction notes can carry candidate data (KVKK):
 * encrypt the rows written before App\Casts\EncryptedText was applied.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('ai_agent_suggestions')->orderBy('id')->each(function (object $row) {
            $update = [];
            foreach (['response_text', 'instruction_note'] as $column) {
                if ($row->$column === null || $row->$column === '' || $this->isEncrypted($row->$column)) {
                    continue;
                }
                $update[$column] = Crypt::encryptString($row->$column);
            }
            if ($update !== []) {
                DB::table('ai_agent_suggestions')->where('id', $row->id)->update($update);
            }
        });
    }

    public function down(): void
    {
        DB::table('ai_agent_suggestions')->orderBy('id')->each(function (object $row) {
            $update = [];
            foreach (['response_text', 'instruction_note'] as $column) {
                if ($row->$column !== null && $row->$column !== '' && $this->isEncrypted($row->$column)) {
                    $update[$column] = Crypt::decryptString($row->$column);
                }
            }
            if ($update !== []) {
                DB::table('ai_agent_suggestions')->where('id', $row->id)->update($update);
            }
        });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }
};
