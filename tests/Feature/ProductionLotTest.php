<?php

use App\Models\Customer;
use App\Models\ProblemSourceType;
use App\Models\Supplier;
use App\Models\Traceability\ProductionLot;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
    $this->actingAs($this->manager);
    $this->lot = fn (string $number, string $type = 'semi', array $more = []) => ProductionLot::create(['lot_number' => $number, 'title' => $number, 'lot_type' => $type, 'status' => 'released', 'quantity' => 100, 'unit' => 'kg', ...$more]);
    $this->act = fn (ProductionLot $lot, string $action, array $data) => $this->post(route('production-lot.action', [$lot->id, $action]), $data);
});

test('a lot number is registered once', function () {
    $data = ['lot_number' => ' H-1 ', 'title' => 'Granül', 'lot_type' => 'raw', 'status' => 'quarantine'];
    $this->post(route('production-lot.store'), $data)->assertSessionHasNoErrors();
    expect(ProductionLot::sole()->lot_number)->toBe('H-1');
    $this->post(route('production-lot.store'), $data)->assertSessionHasErrors('lot_number');
    $this->put(route('production-lot.update', ProductionLot::sole()->id), [...$data, 'title' => 'Yeni'])->assertSessionHasNoErrors();
});

test('lots are traced back to suppliers and forward to customers', function () {
    $supplier = Supplier::create(['code' => 'T1', 'name' => 'Petro']);
    $customer = Customer::create(['code' => 'M1', 'name' => 'Alıcı', 'is_active' => true]);
    $raw = ($this->lot)('H-1', 'raw', ['supplier_id' => $supplier->id]);
    $semi = ($this->lot)('Y-1');
    $product = ($this->lot)('U-1', 'product');
    ($this->act)($semi, 'addinput', ['lot_number' => 'H-1', 'quantity' => 40])->assertSessionHasNoErrors();
    ($this->act)($product, 'addinput', ['lot_number' => 'Y-1', 'quantity' => 10])->assertSessionHasNoErrors();
    ($this->act)($product, 'addshipment', ['customer_id' => $customer->id, 'quantity' => 5, 'shipped_at' => '2026-12-01'])->assertSessionHasNoErrors();
    $this->post(route('problem.store'), ['title' => 'Çapak', 'description' => 'Çapak', 'lot_number' => 'U-1', 'problem_source_type_id' => ProblemSourceType::value('id'), 'severity' => 'medium', 'detected_date' => '2026-12-01'])->assertSessionHasNoErrors();

    $this->get(route('production-lot.show', $raw->id))->assertInertia(fn (AssertableInertia $p) => $p
        ->has('extra.forward', 2)->where('extra.forward.1.lot_number', 'U-1')->where('extra.forward.1.level', 2)
        ->where('extra.shipments.0.customer', 'Alıcı')->where('extra.shipments.0.own', false)
        ->where('extra.remaining', 60)->has('extra.problems', 1));
    $this->get(route('production-lot.show', $product->id))->assertInertia(fn (AssertableInertia $p) => $p
        ->has('extra.back', 2)->where('extra.back.1.supplier', 'Petro'));

    // A lot cannot be made from what was made of it
    ($this->act)($raw, 'addinput', ['lot_number' => 'U-1'])->assertSessionHasErrors('lot_number');
    ($this->act)($raw, 'addinput', ['lot_number' => 'H-1'])->assertSessionHasErrors('lot_number');
    $this->delete(route('production-lot.destroy', $raw->id));
    expect(ProductionLot::find($raw->id))->not->toBeNull();
});

test('only released lots are used, and not more than is left', function () {
    $customer = Customer::create(['code' => 'M1', 'name' => 'Alıcı', 'is_active' => true]);
    $lot = ($this->lot)('Y-1');
    $held = ($this->lot)('H-9', 'raw', ['status' => 'quarantine']);
    ($this->act)($lot, 'addinput', ['lot_number' => 'H-9'])->assertSessionHasErrors('lot_number');
    ($this->act)($held, 'addshipment', ['customer_id' => $customer->id, 'shipped_at' => '2026-12-01'])->assertSessionHasErrors('customer_id');
    ($this->act)($lot, 'addshipment', ['customer_id' => $customer->id, 'quantity' => 101, 'shipped_at' => '2026-12-01'])->assertSessionHasErrors('quantity');
    ($this->act)($lot, 'addshipment', ['customer_id' => $customer->id, 'quantity' => 100, 'shipped_at' => '2026-12-01'])->assertSessionHasNoErrors();
    expect($lot->shipments()->count())->toBe(1);
    $this->put(route('production-lot.update', $lot->id), ['lot_number' => 'Y-1', 'title' => 'Y', 'lot_type' => 'semi', 'status' => 'released', 'quantity' => 50])->assertSessionHasErrors('quantity');

    $reader = User::factory()->create();
    $reader->givePermissionTo('production-lot.view');
    $this->actingAs($reader);
    ($this->act)($lot, 'removeshipment', ['id' => $lot->shipments()->value('id')])->assertForbidden();
    $this->get(route('production-lot.show', $lot->id))->assertInertia(fn (AssertableInertia $p) => $p->where('extra.problems', null)->where('extra.measurements', null));
});
