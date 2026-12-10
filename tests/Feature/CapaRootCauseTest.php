<?php

use App\Models\Capa;
use App\Models\User;

function rootCauseCapa(array $extra = []): Capa
{
    $user = User::factory()->create();

    return Capa::create(['title' => 'Yanlış etiket', 'type' => 'corrective', 'description' => 'x', 'opened_by_id' => $user->id,
        'responsible_id' => $user->id, 'due_date' => now()->addWeek(), ...$extra]);
}

test('5 whys and fishbone are saved and the conclusion becomes the root cause', function () {
    $capa = rootCauseCapa();

    $this->actingAs(User::factory()->create())->put(route('capa.root-cause-analysis', $capa->id), [
        'whys' => ['Etiket yanlış basıldı', 'Ürün kodu elle girildi', 'Barkod okuyucu yok', '', ''],
        'fishbone' => ['man' => ['Yeni operatör', ''], 'machine' => ['Barkod okuyucu yok'], 'method' => [], 'material' => [], 'measurement' => [], 'environment' => []],
        'root_cause' => 'Barkod okuyucu yok',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $capa->refresh();
    expect($capa->root_cause_analysis['whys'])->toHaveCount(3)
        ->and($capa->root_cause_analysis['fishbone']['man'])->toBe(['Yeni operatör'])
        ->and($capa->root_cause_analysis['fishbone']['environment'])->toBe([])
        ->and($capa->root_cause)->toBe('Barkod okuyucu yok');
});

test('a closed capa cannot be re-analysed', function () {
    $capa = rootCauseCapa(['status' => 'closed_effective']);

    $this->actingAs(User::factory()->create())->put(route('capa.root-cause-analysis', $capa->id), ['whys' => ['a'], 'fishbone' => []])
        ->assertStatus(422);
});
