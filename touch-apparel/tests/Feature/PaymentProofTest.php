<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentProof;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_dapat_mengunggah_bukti_transfer(): void
    {
        $order = $this->orderFor(User::factory()->create());

        $this->post(route('member.orders.payment-proof.store', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('login'));
    }

    public function test_member_dapat_mengunggah_bukti_dan_status_berubah(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $order = $this->orderFor($user);

        $this->actingAs($user)
            ->post(route('member.orders.payment-proof.store', $order), [
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertRedirect(route('member.orders.show', $order))
            ->assertSessionHas('status');

        $payment = $order->fresh()->payment;

        $this->assertNotNull($payment);
        $this->assertSame(Payment::PROOF_UPLOADED, $payment->status);
        $this->assertSame((int) $order->total, (int) $payment->amount);
        $this->assertSame(Order::WAITING_VERIFICATION, $order->fresh()->status);
        $this->assertNotNull($payment->latestProof);
        Storage::disk('local')->assertExists($payment->latestProof->path);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'to_status' => Order::WAITING_VERIFICATION,
        ]);
    }

    public function test_member_lain_tidak_dapat_mengunggah_bukti(): void
    {
        Storage::fake('local');

        $order = $this->orderFor(User::factory()->create());
        $other = User::factory()->create();

        $this->actingAs($other)
            ->post(route('member.orders.payment-proof.store', $order), [
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertForbidden();
    }

    public function test_upload_ulang_diblokir_saat_menunggu_verifikasi(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $order = $this->orderFor($user);

        $this->actingAs($user)->post(route('member.orders.payment-proof.store', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $this->actingAs($user)->post(route('member.orders.payment-proof.store', $order), [
            'proof' => UploadedFile::fake()->image('bukti-2.jpg'),
        ])->assertStatus(409);
    }

    public function test_file_tidak_diizinkan_ditolak(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $order = $this->orderFor($user);

        $this->actingAs($user)->post(route('member.orders.payment-proof.store', $order), [
            'proof' => UploadedFile::fake()->create('bukti.exe', 100, 'application/x-msdownload'),
        ])->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payment_proofs', 0);
    }

    public function test_admin_dapat_menyetujui_pembayaran(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::WAITING_VERIFICATION);
        $payment = $this->paymentFor($order, Payment::PROOF_UPLOADED);

        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment));

        $this->assertSame(Payment::VERIFIED, $payment->fresh()->status);
        $this->assertSame($admin->id, (int) $payment->fresh()->verified_by);
        $this->assertNotNull($payment->fresh()->verified_at);
        $this->assertSame(Order::PAID, $order->fresh()->status);
    }

    public function test_penolakan_wajib_menyertakan_alasan(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::WAITING_VERIFICATION);
        $payment = $this->paymentFor($order, Payment::PROOF_UPLOADED);

        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $payment), [])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame(Payment::PROOF_UPLOADED, $payment->fresh()->status);
    }

    public function test_admin_dapat_menolak_dan_member_dapat_unggah_ulang(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $member = User::factory()->create();
        $order = $this->orderFor($member, Order::WAITING_VERIFICATION);
        $payment = $this->paymentFor($order, Payment::PROOF_UPLOADED);

        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'Nominal transfer tidak sesuai.',
        ])->assertRedirect();

        $this->assertSame(Payment::REJECTED, $payment->fresh()->status);
        $this->assertSame(Order::REJECTED_PAYMENT, $order->fresh()->status);
        $this->assertSame('Nominal transfer tidak sesuai.', $payment->fresh()->rejection_reason);
        $this->assertTrue($order->fresh()->canUploadProof());

        $this->actingAs($member)->post(route('member.orders.payment-proof.store', $order), [
            'proof' => UploadedFile::fake()->image('bukti-baru.jpg'),
        ])->assertRedirect();

        $this->assertSame(Payment::PROOF_UPLOADED, $payment->fresh()->status);
        $this->assertNull($payment->fresh()->rejection_reason);
        $this->assertSame(2, $payment->fresh()->proofs()->count());
    }

    public function test_verifikasi_ganda_dicegah(): void
    {
        $admin = $this->admin();
        $order = $this->orderFor(User::factory()->create(), Order::PAID);
        $payment = $this->paymentFor($order, Payment::VERIFIED);

        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertStatus(409);
    }

    public function test_pratinjau_bukti_hanya_untuk_pemilik_dan_admin(): void
    {
        Storage::fake('local');

        $member = User::factory()->create();
        $order = $this->orderFor($member, Order::WAITING_VERIFICATION);
        $payment = $this->paymentFor($order, Payment::PROOF_UPLOADED);
        $proof = PaymentProof::create([
            'payment_id' => $payment->id,
            'uploaded_by' => $member->id,
            'disk' => 'local',
            'path' => 'payment-proofs/bukti.jpg',
            'original_name' => 'bukti.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
        ]);
        Storage::disk('local')->put($proof->path, 'dummy');

        $url = route('member.orders.payment-proof', $order);

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs($member)->get($url)->assertOk();
        $this->actingAs($this->admin())->get(route('admin.payments.proof', $payment))->assertOk();
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function orderFor(User $user, string $status = Order::PENDING_PAYMENT): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'order_number' => 'TOUCH-TEST-'.fake()->unique()->numerify('######'),
            'status' => $status,
            'total' => 150000,
            'customer_name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1',
        ]);
    }

    private function paymentFor(Order $order, string $status): Payment
    {
        return Payment::create([
            'order_id' => $order->id,
            'status' => $status,
            'amount' => $order->total,
        ]);
    }
}
