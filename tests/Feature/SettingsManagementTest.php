<?php

use App\Models\Setting;
use App\Models\Setting\Module;
use App\Models\Setting\PropertyType;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('attaches property types to modules without duplicate pivots', function () {
    $module = Module::create([
        'code' => 'DOC',
        'name' => 'Documents',
        'status' => true,
    ]);
    $type = PropertyType::create([
        'code' => 'TEXT',
        'name' => 'Text',
        'default' => false,
    ]);

    $module->propertyTypes()->attach($type);

    expect($module->propertyTypes->first()->is($type))->toBeTrue()
        ->and($type->modules->first()->is($module))->toBeTrue();
});

it('returns a global setting as JSON', function () {
    Setting::create([
        'code' => 'document_naming_rule',
        'module' => 'document',
        'type' => 'string',
        'value' => 'auto',
    ]);

    $this->getJson(route('global-setting.get-setting', ['code' => 'document_naming_rule']))
        ->assertOk()
        ->assertJsonPath('setting.value', 'auto');
});
