<?php

use App\Models\User;

test('full page inertia responses do not emit oversized Link preload headers', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('risk.index'));

    $response->assertOk();
    $response->assertHeaderMissing('Link');
});
