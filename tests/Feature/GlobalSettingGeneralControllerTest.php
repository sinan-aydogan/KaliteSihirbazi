<?php

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->actingAs(User::factory()->create());

    // Migration already seeds these rows; normalize them to a known value for each test.
    Setting::updateOrCreate(['code' => 'app_name'], ['module' => 'global', 'type' => 'string', 'value' => 'Kalite Sihirbazı']);
    Setting::updateOrCreate(['code' => 'app_name_show_in_title'], ['module' => 'global', 'type' => 'json', 'value' => json_encode(true)]);
});

test('it renders the general settings page with the current settings', function () {
    $this->get(route('global-setting.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Setting/Index')
            ->has('settings', 2)
        );
});

test('it shares the app name and title toggle on every page', function () {
    $this->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('app.name', 'Kalite Sihirbazı')
            ->where('app.showNameInTitle', true)
        );
});

test('it persists a new app name and title toggle', function () {
    $this->post(route('global-setting.general.update'), [
        'app_name' => ['value' => 'Yeni İsim', 'type' => 'string'],
        'app_name_show_in_title' => ['value' => false, 'type' => 'json'],
    ])->assertSessionHasNoErrors();

    expect(Setting::where('code', 'app_name')->value('value'))->toBe('Yeni İsim')
        ->and(json_decode(Setting::where('code', 'app_name_show_in_title')->value('value')))->toBeFalse();

    $this->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('app.name', 'Yeni İsim')
            ->where('app.showNameInTitle', false)
        );
});

test('it rejects an app name that is too long', function () {
    $this->post(route('global-setting.general.update'), [
        'app_name' => ['value' => str_repeat('a', 256), 'type' => 'string'],
    ])->assertSessionHasErrors('app_name.value');
});

test('only system administrators may change the general settings', function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->actingAs(User::factory()->create());

    $this->post(route('global-setting.general.update'), ['app_name' => ['value' => 'X', 'type' => 'string']])->assertForbidden();
});
