<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_tidak_dapat_membuka_daftar_pesanan_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.orders.index'))
            ->assertForbidden();
    }

    public function test_daftar_pesanan_admin_terpaginate_20(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 25; $i++) {
            $this->orderFor(User::factory()->create(), Order::PENDING_PAYMENT, 'TOUCH-PAGE-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT));
        }

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertViewHas('orders', fn ($orders) => $orders->count() === 20
                && $orders->total() === 25
                && $orders->perPage() === 20);
    }

    public function test_pencarian_dan_filter_status_tidak_hilang_saat_paginasi(): void
    {
        $admin = $this->admin();
        $member = User::factory()->create();

        $this->orderFor($member, Order::SHIPPED, 'TOUCH-CARI-1234');
        $this->orderFor($member, Order::PENDING_PAYMENT, 'TOUCH-LAIN-9999');

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => 'TOUCH-CARI', 'status' => Order::SHIPPED]))
            ->assertOk()
            ->assertViewHas('orders', fn ($orders) => $orders->count() === 1
                && $orders->total() === 1
                && $orders->first()->order_number === 'TOUCH-CARI-1234');
    }

    public function test_admin_membuka_detail_pesanan(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::PENDING_PAYMENT, 'TOUCH-DETAIL-1');

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('TOUCH-DETAIL-1')
            ->assertSee('Lihat pesanan');
    }

    public function test_nomor_resi_wajib_saat_mengirim(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::PAID);

        $this->actingAs($admin)
            ->post(route('admin.orders.ship', $order), [])
            ->assertSessionHasErrors('tracking_number');

        $this->assertSame(Order::PAID, $order->fresh()->status);
    }

    public function test_admin_mengirim_pesanan_dengan_nomor_resi(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::PAID);

        $this->actingAs($admin)
            ->post(route('admin.orders.ship', $order), ['tracking_number' => 'JNE1234567890'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::SHIPPED, $order->fresh()->status);
        $this->assertSame('JNE1234567890', $order->fresh()->tracking_number);
        $this->assertNotNull($order->fresh()->shipped_at);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'to_status' => Order::SHIPPED,
            'note' => 'No. resi: JNE1234567890',
        ]);
    }

    public function test_pesanan_tidak_dapat_dikirim_sebelum_lunas(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::PENDING_PAYMENT);

        $this->actingAs($admin)
            ->post(route('admin.orders.ship', $order), ['tracking_number' => 'JNE1'])
            ->assertStatus(409);
    }

    public function test_admin_dapat_menyelesaikan_pesanan_dalam_pengiriman(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::SHIPPED, 'TOUCH-KIRIM-1');

        $this->actingAs($admin)
            ->post(route('admin.orders.complete', $order))
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::COMPLETED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->completed_at);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $admin->id,
            'to_status' => Order::COMPLETED,
        ]);
    }

    public function test_member_dapat_menyelesaikan_pesanan_miliknya_sendiri(): void
    {
        $member = User::factory()->create();
        $order = $this->orderFor($member, Order::SHIPPED, 'TOUCH-MEMBER-1');

        $this->actingAs($member)
            ->get(route('member.orders.show', $order))
            ->assertOk()
            ->assertSee('TOUCH-MEMBER-1')
            ->assertSee('Selesaikan pesanan');

        $this->actingAs($member)
            ->post(route('member.orders.complete', $order))
            ->assertRedirect(route('member.orders.show', $order));

        $this->assertSame(Order::COMPLETED, $order->fresh()->status);
    }

    public function test_member_tidak_dapat_menyelesaikan_pesanan_orang_lain(): void
    {
        $order = $this->orderFor(User::factory()->create(), Order::SHIPPED);

        $this->actingAs(User::factory()->create())
            ->post(route('member.orders.complete', $order))
            ->assertForbidden();

        $this->assertSame(Order::SHIPPED, $order->fresh()->status);
    }

    public function test_member_tidak_dapat_menyelesaikan_pesanan_yang_belum_dikirim(): void
    {
        $member = User::factory()->create();
        $order = $this->orderFor($member, Order::PAID);

        $this->actingAs($member)
            ->post(route('member.orders.complete', $order))
            ->assertStatus(409);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function orderFor(User $user, string $status, ?string $number = null): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'order_number' => $number ?? 'TOUCH-TEST-'.fake()->unique()->numerify('######'),
            'status' => $status,
            'total' => 150000,
            'customer_name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1',
        ]);
    }
}
