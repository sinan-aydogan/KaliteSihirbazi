<?php

namespace App\Services\Ai;

use App\Models\Capa;
use App\Models\Problem;
use Illuminate\Database\Eloquent\Model;

/** What an agent is told about the record it is asked to help with. */
class SuggestionContext
{
    public static function for(Model $record): string
    {
        return match (true) {
            $record instanceof Capa => "Başlık: {$record->title}\nAçıklama: {$record->description}\nMevcut Kök Neden: {$record->root_cause}",
            $record instanceof Problem => "Başlık: {$record->title}\nAçıklama: {$record->description}",
            default => '',
        };
    }
}
