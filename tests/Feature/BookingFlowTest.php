<?php

namespace Tests\Feature;

use App\Models\DetailPenumpang;
use App\Models\ETicket;
use App\Models\JadwalKeberangkatan;
use App\Models\Kapal;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pulau;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedSchedule(array $overrides = []): JadwalKeberangkatan
    {
        $pulau = Pulau::create([
            'nama_pulau' => 'Pulau Tidung',
            'slug' => 'pulau-tidung',
            'dermaga_asal' => 'Kali Adem',
        ]);

        $kapal = Kapal::create([
            'nama_kapal' => 'KM Bahari',
            'jenis_kapal' => 'Speedboat',
            'kapasitas_maks' => 10,
        ]);

        return JadwalKeberangkatan::create(array_merge([
            'id_pulau' => $pulau->id_pulau,
            'id_kapal' => $kapal->id_kapal,
            'tanggal_berangkat' => now()->addDay()->toDateString(),
            'jam_berangkat' => '08:00',
            'harga_tiket' => 150000,
            'sisa_kuota' => 5,
            'status_jadwal' => 'tersedia',
        ], $overrides));
    }

    private function passengerPayload(string $seat = 'A1'): array
    {
        return [[
            'nik' => '1234567890123456',
            'nama_penumpang' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'nomor_kursi' => $seat,
        ]];
    }

    private function createBooking(User $user, JadwalKeberangkatan $jadwal, string $seat = 'A1'): Pemesanan
    {
        $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => $this->passengerPayload($seat),
        ])->assertRedirect();

        return Pemesanan::latest('id_pemesanan')->firstOrFail();
    }

    public function test_public_pages_render(): void
    {
        $this->seedSchedule();

        $this->get(route('home'))->assertOk();
        $this->get(route('jadwal.index'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('booking.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pengelola.dashboard'))->assertRedirect(route('login'));
    }

    public function test_register_login_and_logout(): void
    {
        $this->post(route('register'), [
            'name' => 'Siti',
            'email' => 'siti@example.test',
            'no_hp' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'siti@example.test', 'role' => 'wisatawan']);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'));

        $this->post('/login', ['email' => $admin->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_checkout_and_seats_pages_render(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();

        $this->actingAs($user)->get(route('booking.checkout', $jadwal))->assertOk();
        $this->actingAs($user)->get(route('booking.seats', $jadwal))->assertOk();
    }

    public function test_booking_reduces_quota_and_redirects_to_payment(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();

        $response = $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => $this->passengerPayload(),
        ]);

        $pemesanan = Pemesanan::firstOrFail();

        $response->assertRedirect(route('payment.show', $pemesanan->kode_booking));
        $this->assertSame(4, $jadwal->fresh()->sisa_kuota);
        $this->assertSame('pending', $pemesanan->status_pesanan);
        $this->assertSame('150000.00', $pemesanan->total_bayar);
        $this->assertDatabaseHas('detail_penumpang', ['id_pemesanan' => $pemesanan->id_pemesanan, 'nik' => '1234567890123456']);
    }

    public function test_booking_rejects_invalid_payload_and_insufficient_quota(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule(['sisa_kuota' => 0, 'status_jadwal' => 'penuh']);

        $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => [['nik' => '123', 'nama_penumpang' => 'X', 'jenis_kelamin' => 'Z']],
        ])->assertSessionHasErrors(['penumpang.0.nik', 'penumpang.0.jenis_kelamin']);

        $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => $this->passengerPayload(),
        ])->assertSessionHasErrors('id_jadwal');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    public function test_booking_rejects_duplicate_seat_and_duplicate_passenger_seat(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();
        $this->createBooking($user, $jadwal, 'A1');

        $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => $this->passengerPayload('A1'),
        ])->assertStatus(409);

        $this->actingAs($user)->post(route('booking.store'), [
            'id_jadwal' => $jadwal->id_jadwal,
            'penumpang' => [
                $this->passengerPayload('B1')[0],
                array_merge($this->passengerPayload('B1')[0], ['nik' => '6543210987654321']),
            ],
        ])->assertSessionHasErrors('penumpang');

        $this->assertDatabaseCount('pemesanan', 1);
    }

    public function test_payment_process_creates_pending_payment(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();
        $pemesanan = $this->createBooking($user, $jadwal);

        $this->actingAs($user)->post(route('payment.process', $pemesanan->kode_booking), [
            'metode_pembayaran' => 'bank_transfer',
        ])->assertRedirect(route('payment.show', $pemesanan->kode_booking));

        $this->assertDatabaseHas('pembayaran', [
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'metode_pembayaran' => 'bank_transfer',
            'status_bayar' => 'pending',
        ]);
        $this->actingAs($user)->get(route('payment.show', $pemesanan->kode_booking))->assertOk();
    }

    public function test_other_user_cannot_view_payment_or_ticket(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $jadwal = $this->seedSchedule();
        $pemesanan = $this->createBooking($owner, $jadwal);

        $this->actingAs($other)->get(route('payment.show', $pemesanan->kode_booking))->assertForbidden();

        $pemesanan->update(['status_pesanan' => 'lunas']);
        ETicket::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'kode_qr' => 'QR-TEST-1',
            'status_checkin' => 'belum',
        ]);

        $this->actingAs($other)->get(route('ticket.show', $pemesanan->kode_booking))->assertForbidden();
        $this->actingAs($owner)->get(route('ticket.show', $pemesanan->kode_booking))->assertOk();
    }

    public function test_webhook_settlement_marks_paid_and_issues_ticket(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();
        $pemesanan = $this->createBooking($user, $jadwal);
        Pembayaran::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'metode_pembayaran' => 'bank_transfer',
            'transaction_id_gateway' => 'TX-1',
            'status_bayar' => 'pending',
        ]);

        $this->postJson(route('payment.webhook'), [
            'order_id' => $pemesanan->kode_booking,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => 'ignored-when-no-server-key',
            'transaction_status' => 'settlement',
            'transaction_id' => 'TX-1',
            'payment_type' => 'bank_transfer',
        ])->assertOk();

        $this->assertSame('lunas', $pemesanan->fresh()->status_pesanan);
        $this->assertSame('settlement', $pemesanan->pembayaran()->first()->status_bayar);
        $this->assertNotNull($pemesanan->fresh()->eTicket);
        $this->assertSame('belum', $pemesanan->fresh()->eTicket->status_checkin);
    }

    public function test_webhook_rejects_bad_signature_and_handles_expire(): void
    {
        config(['services.midtrans.server_key' => 'secret-key']);

        $user = User::factory()->create();
        $jadwal = $this->seedSchedule(['sisa_kuota' => 4]);
        $pemesanan = $this->createBooking($user, $jadwal);

        $this->postJson(route('payment.webhook'), [
            'order_id' => $pemesanan->kode_booking,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => 'wrong',
            'transaction_status' => 'settlement',
        ])->assertForbidden();

        $this->assertSame('pending', $pemesanan->fresh()->status_pesanan);

        $signature = hash('sha512', $pemesanan->kode_booking.'200'.'150000.00'.'secret-key');

        $this->postJson(route('payment.webhook'), [
            'order_id' => $pemesanan->kode_booking,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => $signature,
            'transaction_status' => 'expire',
            'transaction_id' => 'TX-EXPIRE',
            'payment_type' => 'bank_transfer',
        ])->assertOk();

        $this->assertSame('expired', $pemesanan->fresh()->status_pesanan);
        $this->assertSame(4, $jadwal->fresh()->sisa_kuota);
    }

    public function test_webhook_unknown_booking_returns_404(): void
    {
        $this->postJson(route('payment.webhook'), [
            'order_id' => 'BK-UNKNOWN',
            'transaction_status' => 'settlement',
        ])->assertNotFound();
    }

    public function test_ticket_requires_paid_booking(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule();
        $pemesanan = $this->createBooking($user, $jadwal);

        $this->actingAs($user)->get(route('ticket.show', $pemesanan->kode_booking))->assertNotFound();
    }

    public function test_cancel_expired_command_releases_quota(): void
    {
        $user = User::factory()->create();
        $jadwal = $this->seedSchedule(['sisa_kuota' => 4]);
        $pemesanan = $this->createBooking($user, $jadwal);
        $pemesanan->update(['batas_bayar' => now()->subMinute()]);
        Pembayaran::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'metode_pembayaran' => 'bank_transfer',
            'transaction_id_gateway' => 'TX-EXP',
            'status_bayar' => 'pending',
        ]);

        $this->artisan('bookings:cancel-expired')->assertSuccessful();

        $this->assertSame('expired', $pemesanan->fresh()->status_pesanan);
        $this->assertSame('expire', $pemesanan->pembayaran()->first()->status_bayar);
        $this->assertSame(4, $jadwal->fresh()->sisa_kuota);
    }
}
