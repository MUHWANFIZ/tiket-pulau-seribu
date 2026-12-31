<?php

namespace Tests\Feature;

use App\Models\DetailPenumpang;
use App\Models\ETicket;
use App\Models\JadwalKeberangkatan;
use App\Models\Kapal;
use App\Models\Pemesanan;
use App\Models\Pulau;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeSchedule(array $overrides = []): JadwalKeberangkatan
    {
        $pulau = Pulau::create([
            'nama_pulau' => 'Pulau Pari',
            'slug' => 'pulau-pari',
            'dermaga_asal' => 'Kali Adem',
        ]);
        $kapal = Kapal::create([
            'nama_kapal' => 'KM Samudra',
            'jenis_kapal' => 'Speedboat',
            'kapasitas_maks' => 8,
        ]);

        return JadwalKeberangkatan::create(array_merge([
            'id_pulau' => $pulau->id_pulau,
            'id_kapal' => $kapal->id_kapal,
            'tanggal_berangkat' => now()->addDay()->toDateString(),
            'jam_berangkat' => '09:00',
            'harga_tiket' => 100000,
            'sisa_kuota' => 8,
            'status_jadwal' => 'tersedia',
        ], $overrides));
    }

    private function makePaidBooking(JadwalKeberangkatan $jadwal): Pemesanan
    {
        $pemesanan = Pemesanan::create([
            'kode_booking' => 'BK-TEST-0001',
            'id_user' => User::factory()->create()->id_user,
            'id_jadwal' => $jadwal->id_jadwal,
            'jumlah_penumpang' => 1,
            'total_bayar' => 100000,
            'status_pesanan' => 'lunas',
            'batas_bayar' => now()->addMinutes(15),
        ]);

        DetailPenumpang::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'nik' => '3201010101010001',
            'nama_penumpang' => 'Andi Wijaya',
            'jenis_kelamin' => 'L',
            'nomor_kursi' => 'A1',
        ]);

        ETicket::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'kode_qr' => 'QR-TEST-0001',
            'status_checkin' => 'belum',
        ]);

        return $pemesanan;
    }

    public function test_role_access_matrix(): void
    {
        $wisatawan = User::factory()->create(['role' => 'wisatawan']);
        $pengelola = User::factory()->create(['role' => 'pengelola']);
        $admin = $this->admin();

        $this->actingAs($wisatawan)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($wisatawan)->get(route('pengelola.dashboard'))->assertForbidden();

        $this->actingAs($pengelola)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pengelola)->get(route('pengelola.dashboard'))->assertOk();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.dashboard'))->assertOk();
    }

    public function test_admin_management_pages_render(): void
    {
        $this->makeSchedule();
        $admin = $this->admin();

        foreach ([
            route('admin.pulau.index'),
            route('admin.pulau.create'),
            route('admin.kapal.index'),
            route('admin.kapal.create'),
            route('admin.jadwal.index'),
            route('admin.jadwal.create'),
            route('admin.checkin.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_can_crud_pulau(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.pulau.store'), [
            'nama_pulau' => 'Pulau Harapan',
            'dermaga_asal' => 'Kali Adem',
        ])->assertRedirect(route('admin.pulau.index'));

        $pulau = Pulau::where('nama_pulau', 'Pulau Harapan')->firstOrFail();
        $this->assertSame('pulau-harapan-kali-adem', $pulau->slug);

        $this->actingAs($admin)->get(route('admin.pulau.edit', $pulau))->assertOk();
        $this->actingAs($admin)->put(route('admin.pulau.update', $pulau), [
            'nama_pulau' => 'Pulau Harapan Baru',
            'slug' => 'pulau-harapan-baru',
            'dermaga_asal' => 'Marina Ancol',
        ])->assertRedirect(route('admin.pulau.index'));
        $this->assertSame('Pulau Harapan Baru', $pulau->fresh()->nama_pulau);

        $this->actingAs($admin)->delete(route('admin.pulau.destroy', $pulau))
            ->assertRedirect(route('admin.pulau.index'));
        $this->assertDatabaseMissing('pulau', ['id_pulau' => $pulau->id_pulau]);
    }

    public function test_pulau_with_schedule_cannot_be_deleted(): void
    {
        $jadwal = $this->makeSchedule();

        $this->actingAs($this->admin())
            ->delete(route('admin.pulau.destroy', $jadwal->id_pulau))
            ->assertSessionHasErrors('pulau');

        $this->assertDatabaseHas('pulau', ['id_pulau' => $jadwal->id_pulau]);
    }

    public function test_admin_can_crud_kapal_and_delete_is_blocked_when_used(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.kapal.store'), [
            'nama_kapal' => 'KM Nusantara',
            'jenis_kapal' => 'Feri',
            'kapasitas_maks' => 60,
        ])->assertRedirect(route('admin.kapal.index'));

        $kapal = Kapal::where('nama_kapal', 'KM Nusantara')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.kapal.update', $kapal), [
            'nama_kapal' => 'KM Nusantara 2',
            'jenis_kapal' => 'Feri',
            'kapasitas_maks' => 70,
        ])->assertRedirect(route('admin.kapal.index'));
        $this->assertSame(70, $kapal->fresh()->kapasitas_maks);

        $jadwal = $this->makeSchedule(['id_kapal' => $kapal->id_kapal]);
        $this->actingAs($admin)->delete(route('admin.kapal.destroy', $kapal))
            ->assertSessionHasErrors('kapal');
        $this->assertDatabaseHas('kapal', ['id_kapal' => $kapal->id_kapal]);

        $kapalUnused = Kapal::create(['nama_kapal' => 'KM Kosong', 'jenis_kapal' => 'Speedboat', 'kapasitas_maks' => 5]);
        $this->actingAs($admin)->delete(route('admin.kapal.destroy', $kapalUnused))
            ->assertRedirect(route('admin.kapal.index'));
        $this->assertDatabaseMissing('kapal', ['id_kapal' => $kapalUnused->id_kapal]);
    }

    public function test_admin_can_crud_jadwal_with_capacity_default_and_delete_guard(): void
    {
        $admin = $this->admin();
        $jadwal = $this->makeSchedule();
        $kapal = Kapal::where('nama_kapal', 'KM Samudra')->firstOrFail();
        $pulau = Pulau::where('slug', 'pulau-pari')->firstOrFail();

        $payload = [
            'id_pulau' => $pulau->id_pulau,
            'id_kapal' => $kapal->id_kapal,
            'tanggal_berangkat' => now()->addDays(2)->toDateString(),
            'jam_berangkat' => '10:30',
            'harga_tiket' => 120000,
            'status_jadwal' => 'tersedia',
        ];

        $this->actingAs($admin)->post(route('admin.jadwal.store'), $payload)
            ->assertRedirect(route('admin.jadwal.index'));

        $created = JadwalKeberangkatan::where('jam_berangkat', '10:30')->firstOrFail();
        $this->assertSame(8, $created->sisa_kuota);

        $this->actingAs($admin)->put(route('admin.jadwal.update', $created), array_merge($payload, [
            'harga_tiket' => 130000,
            'sisa_kuota' => 7,
        ]))->assertRedirect(route('admin.jadwal.index'));
        $this->assertSame(7, $created->fresh()->sisa_kuota);

        $this->actingAs($admin)->delete(route('admin.jadwal.destroy', $created))
            ->assertRedirect(route('admin.jadwal.index'));
        $this->assertDatabaseMissing('jadwal_keberangkatan', ['id_jadwal' => $created->id_jadwal]);

        $this->actingAs($admin)->post(route('admin.jadwal.store'), [
            'id_pulau' => 999,
            'id_kapal' => 999,
            'tanggal_berangkat' => 'bukan-tanggal',
            'jam_berangkat' => '99:99',
            'harga_tiket' => -1,
            'status_jadwal' => 'invalid',
        ])->assertSessionHasErrors(['id_pulau', 'id_kapal', 'tanggal_berangkat', 'jam_berangkat', 'harga_tiket', 'status_jadwal']);
    }

    public function test_jadwal_with_booking_cannot_be_deleted(): void
    {
        $jadwal = $this->makeSchedule();
        $this->makePaidBooking($jadwal);

        $this->actingAs($this->admin())
            ->delete(route('admin.jadwal.destroy', $jadwal))
            ->assertSessionHasErrors('jadwal');

        $this->assertDatabaseHas('jadwal_keberangkatan', ['id_jadwal' => $jadwal->id_jadwal]);
    }

    public function test_checkin_verify_flow(): void
    {
        $admin = $this->admin();
        $jadwal = $this->makeSchedule();
        $pemesanan = $this->makePaidBooking($jadwal);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), ['kode_qr' => 'QR-TIDAK-ADA'])
            ->assertNotFound()
            ->assertJson(['valid' => false]);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), ['kode_qr' => 'QR-TEST-0001'])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'kode_booking' => 'BK-TEST-0001',
                'kapal' => 'KM Samudra',
                'jumlah_penumpang' => 1,
            ]);

        $this->assertSame('sudah', ETicket::firstOrFail()->status_checkin);
        $this->assertNotNull(ETicket::firstOrFail()->waktu_checkin);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), ['kode_qr' => 'QR-TEST-0001'])
            ->assertStatus(409)
            ->assertJson(['valid' => false]);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), [])
            ->assertUnprocessable();
    }

    public function test_checkin_rejects_unpaid_ticket_and_cancelled_schedule(): void
    {
        $admin = $this->admin();
        $jadwal = $this->makeSchedule();
        $pemesanan = $this->makePaidBooking($jadwal);
        $pemesanan->update(['status_pesanan' => 'pending']);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), ['kode_qr' => 'QR-TEST-0001'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);

        $pemesanan->update(['status_pesanan' => 'lunas']);
        $jadwal->update(['status_jadwal' => 'batal']);

        $this->actingAs($admin)->postJson(route('admin.checkin.verify'), ['kode_qr' => 'QR-TEST-0001'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);
    }

    public function test_manifest_page_and_csv_export(): void
    {
        $admin = $this->admin();
        $jadwal = $this->makeSchedule();
        $this->makePaidBooking($jadwal);

        $this->actingAs($admin)->get(route('admin.manifest.show', $jadwal))
            ->assertOk()
            ->assertSee('Andi Wijaya');

        $response = $this->actingAs($admin)->get(route('admin.manifest.export', $jadwal));
        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('Kode Booking', $csv);
        $this->assertStringContainsString('BK-TEST-0001', $csv);
        $this->assertStringContainsString('Andi Wijaya', $csv);
        $this->assertStringContainsString('Belum Check-in', $csv);
    }

    public function test_manifest_excludes_unpaid_bookings(): void
    {
        $admin = $this->admin();
        $jadwal = $this->makeSchedule();
        $pemesanan = $this->makePaidBooking($jadwal);
        $pemesanan->update(['status_pesanan' => 'pending']);

        $this->actingAs($admin)->get(route('admin.manifest.show', $jadwal))
            ->assertOk()
            ->assertDontSee('Andi Wijaya');
    }

    public function test_schedule_index_filters_by_passenger_count_and_route(): void
    {
        $jadwal = $this->makeSchedule(['sisa_kuota' => 2]);

        $this->get(route('jadwal.index', ['jumlah_penumpang' => 3]))->assertOk()->assertDontSee('09:00');
        $this->get(route('jadwal.index', ['jumlah_penumpang' => 2, 'dermaga_asal' => 'Kali Adem']))->assertOk()->assertSee('09:00');
        $this->get(route('jadwal.index', ['dermaga_asal' => 'Tidak Ada']))->assertOk()->assertDontSee('09:00');
    }
}
