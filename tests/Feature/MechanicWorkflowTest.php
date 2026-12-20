<?php

namespace Tests\Feature;

use App\Models\Mechanic;
use App\Models\CatalogItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MechanicWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function mechanic(string $email, string $plate): array
    {
        $user = User::create(['name' => 'Mekanik', 'email' => $email, 'password' => 'password', 'role' => 'mekanik', 'is_active' => true]);
        $mechanic = Mechanic::create(['user_id' => $user->id, 'name' => 'Mekanik '.$plate, 'commission_rate' => 20, 'is_active' => true]);
        $vehicle = Vehicle::create(['plate_number' => $plate, 'brand_model' => 'Honda Vario', 'vehicle_type' => 'motor', 'owner_name' => 'Pemilik']);
        return [$user, $mechanic, $vehicle];
    }

    private function order(Mechanic $mechanic, Vehicle $vehicle, string $status = 'antre'): WorkOrder
    {
        return WorkOrder::create(['wo_number' => 'WO-'.uniqid(), 'vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanic->id, 'complaint' => 'Tes servis', 'status' => $status, 'payment_status' => 'unpaid']);
    }

    public function test_mechanic_only_views_assigned_work_orders(): void
    {
        [$user, $mechanic, $vehicle] = $this->mechanic('one@example.test', 'B 1111 AAA');
        [, $otherMechanic, $otherVehicle] = $this->mechanic('two@example.test', 'B 2222 BBB');
        $own = $this->order($mechanic, $vehicle);
        $other = $this->order($otherMechanic, $otherVehicle);
        $this->actingAs($user)->get(route('work-orders.show', $own))->assertOk();
        $this->actingAs($user)->get(route('work-orders.show', $other))->assertForbidden();
        $this->actingAs($user)->get(route('work-orders.index'))->assertOk()->assertSee($own->wo_number)->assertDontSee($other->wo_number);
    }

    public function test_status_transitions_and_completion_timestamp(): void
    {
        [$user, $mechanic, $vehicle] = $this->mechanic('mechanic@example.test', 'B 3333 CCC');
        $order = $this->order($mechanic, $vehicle);
        $this->actingAs($user)->patch(route('work-orders.status', $order), ['status' => 'dikerjakan'])->assertRedirect();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'dikerjakan', 'payment_status' => 'unpaid']);
        $this->actingAs($user)->patch(route('work-orders.status', $order), ['status' => 'selesai'])->assertRedirect();
        $this->assertNotNull($order->fresh()->completed_at);
        $this->actingAs($user)->patch(route('work-orders.status', $order), ['status' => 'antre'])->assertSessionHasErrors('status');
    }

    public function test_cashier_can_change_status_under_current_project_rules(): void
    {
        [, $mechanic, $vehicle] = $this->mechanic('assigned@example.test', 'B 4444 DDD');
        $cashier = User::create(['name' => 'Kasir', 'email' => 'cashier@example.test', 'password' => 'password', 'role' => 'kasir', 'is_active' => true]);
        $order = $this->order($mechanic, $vehicle);
        $this->actingAs($cashier)->patch(route('work-orders.status', $order), ['status' => 'dikerjakan'])->assertRedirect();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'dikerjakan']);
    }

    public function test_admin_can_apply_allowed_transition(): void
    {
        [, $mechanic, $vehicle] = $this->mechanic('admin-assigned@example.test', 'B 5555 EEE');
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $order = $this->order($mechanic, $vehicle, 'menunggu_part');
        $this->actingAs($admin)->patch(route('work-orders.status', $order), ['status' => 'dikerjakan', 'correction_reason' => 'Koreksi oleh admin'])->assertRedirect();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'dikerjakan']);
    }

    public function test_admin_can_create_mechanic_login_with_hashed_password(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin-create@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->post(route('admin.mechanics.store'), [
            'name' => 'Mekanik Baru', 'phone' => '081200000001', 'commission_rate' => 20, 'is_active' => 1,
            'account_name' => 'Akun Mekanik Baru', 'account_email' => 'new-mechanic@example.test', 'account_password' => 'secure-pass-123',
        ])->assertRedirect();
        $account = User::where('email', 'new-mechanic@example.test')->firstOrFail();
        $this->assertSame('mekanik', $account->role);
        $this->assertTrue($account->is_active);
        $this->assertTrue(Hash::check('secure-pass-123', $account->password));
        $this->assertDatabaseHas('mechanics', ['user_id' => $account->id, 'name' => 'Mekanik Baru']);
    }

    public function test_duplicate_email_is_rejected_and_blank_edit_password_keeps_old_password(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin-edit@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        [$account, $mechanic] = $this->mechanic('existing@example.test', 'B 6666 FFF');
        $other = User::create(['name' => 'Akun Lain', 'email' => 'taken@example.test', 'password' => 'password', 'role' => 'mekanik', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.mechanics.update', $mechanic), [
            'name' => $mechanic->name, 'commission_rate' => 20, 'is_active' => 1,
            'account_name' => $account->name, 'account_email' => $other->email, 'account_password' => '',
        ])->assertSessionHasErrors('account_email');

        $this->actingAs($admin)->put(route('admin.mechanics.update', $mechanic), [
            'name' => $mechanic->name, 'commission_rate' => 20, 'is_active' => 1,
            'account_name' => 'Nama Diperbarui', 'account_email' => $account->email, 'account_password' => '',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('password', $account->fresh()->password));
    }

    public function test_inactive_mechanic_and_wrong_password_cannot_log_in(): void
    {
        [$inactive, $mechanic] = $this->mechanic('inactive@example.test', 'B 7777 GGG');
        $inactive->update(['is_active' => false]);
        $this->post(route('login.store'), ['email' => $inactive->email, 'password' => 'password'])->assertSessionHasErrors('email');

        [, , $activeUser] = $this->mechanic('active@example.test', 'B 8888 HHH');
        $this->post(route('login.store'), ['email' => $activeUser->email, 'password' => 'wrong-password'])->assertSessionHasErrors('email');
    }

    public function test_mechanic_login_redirects_to_own_dashboard_and_admin_sees_all_orders(): void
    {
        [$user, $mechanic, $vehicle] = $this->mechanic('dashboard@example.test', 'B 9999 III');
        [, $otherMechanic, $otherVehicle] = $this->mechanic('other-dashboard@example.test', 'B 1010 JJJ');
        $own = $this->order($mechanic, $vehicle);
        $other = $this->order($otherMechanic, $otherVehicle);
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('mekanik.dashboard'));
        $this->get(route('mekanik.dashboard'))->assertOk()->assertSee($own->wo_number)->assertDontSee($other->wo_number);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin-list@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('work-orders.index'))->assertOk()->assertSee($own->wo_number)->assertSee($other->wo_number);
    }

    public function test_all_allowed_transitions_work_and_terminal_states_cannot_change(): void
    {
        [$user, $mechanic, $vehicle] = $this->mechanic('transitions@example.test', 'B 1212 KKK');
        foreach ([
            ['antre', 'batal'],
            ['dikerjakan', 'menunggu_part'],
            ['menunggu_part', 'dikerjakan'],
            ['dikerjakan', 'batal'],
        ] as [$from, $to]) {
            $order = $this->order($mechanic, $vehicle, $from);
            $this->actingAs($user)->patch(route('work-orders.status', $order), ['status' => $to])->assertRedirect();
            $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => $to]);
        }
        foreach (['selesai', 'batal'] as $terminalStatus) {
            $order = $this->order($mechanic, $vehicle, $terminalStatus);
            $this->actingAs($user)->patch(route('work-orders.status', $order), ['status' => 'dikerjakan'])->assertSessionHasErrors('status');
        }
        $order = $this->order($mechanic, $vehicle);
        $this->actingAs($user)->get(route('work-orders.status', $order))->assertMethodNotAllowed();
    }

    public function test_admin_and_cashier_dashboards_and_cashier_work_order_flow(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin-regression@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $cashier = User::create(['name' => 'Kasir', 'email' => 'cashier-regression@example.test', 'password' => 'password', 'role' => 'kasir', 'is_active' => true]);
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $cashier->email, 'password' => 'password'])->assertRedirect(route('kasir.dashboard'));
        $this->get(route('kasir.dashboard'))->assertOk();

        $vehicle = Vehicle::create(['plate_number' => 'B 1313 LLL', 'brand_model' => 'Honda Beat', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);
        $catalogItem = CatalogItem::create(['code' => 'TEST-SERVICE', 'type' => 'service', 'name' => 'Jasa tes', 'unit' => 'jasa', 'cost_price' => 0, 'selling_price' => 25000, 'stock' => 0, 'min_stock' => 0, 'is_active' => true]);
        $this->get(route('work-orders.create'))->assertOk();
        $this->post(route('work-orders.store'), ['vehicle_id' => $vehicle->id, 'items' => [['catalog_item_id' => $catalogItem->id, 'qty' => 1]]])->assertRedirect();
        $order = WorkOrder::latest('id')->firstOrFail();
        $this->get(route('work-orders.index'))->assertOk()->assertSee($order->wo_number);
        $this->get(route('work-orders.show', $order))->assertOk()->assertSee('Jasa tes');
    }
}
