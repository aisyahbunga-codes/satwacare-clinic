<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pasien;
use App\Models\Pemilik;
use App\Models\PengaturanGajiAdmin;
use App\Models\PengeluaranOperasional;
use App\Models\RekamMedis;
use App\Models\TutupBuku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClinicSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createUsers(): array
    {
        return [
            'admin' => User::factory()->create(['role' => 'admin', 'email' => 'admin@test.com']),
            'dokter' => User::factory()->create(['role' => 'dokter', 'email' => 'dokter@test.com']),
            'owner' => User::factory()->create(['role' => 'owner', 'email' => 'owner@test.com']),
        ];
    }

    public function test_guest_and_role_middleware_protect_all_dashboards(): void
    {
        $users = $this->createUsers();

        $this->get('/admin')->assertRedirect('/login');
        $this->get('/dokter')->assertRedirect('/login');
        $this->get('/owner')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');

        $this->actingAs($users['admin'])->get('/admin')->assertOk();
        $this->actingAs($users['admin'])->get('/dokter')->assertForbidden();
        $this->actingAs($users['admin'])->get('/owner')->assertForbidden();

        $this->actingAs($users['dokter'])->get('/dokter')->assertOk();
        $this->actingAs($users['dokter'])->get('/admin')->assertForbidden();
        $this->actingAs($users['dokter'])->get('/owner')->assertForbidden();

        $this->actingAs($users['owner'])->get('/owner')->assertOk();
        $this->actingAs($users['owner'])->get('/admin')->assertForbidden();
        $this->actingAs($users['owner'])->get('/dokter')->assertForbidden();
    }

    public function test_full_clinical_billing_and_delete_protection_flow(): void
    {
        $users = $this->createUsers();

        $layanan1 = Layanan::create(['nama_layanan' => 'Pemeriksaan Umum', 'harga' => 50000, 'aktif' => true]);
        $layanan2 = Layanan::create(['nama_layanan' => 'Vaksinasi', 'harga' => 150000, 'aktif' => true]);

        // 1. Admin tambah pemilik & pasien (no_rm otomatis)
        $this->actingAs($users['admin'])
            ->post('/admin/pemilik', [
                'nama' => 'Budi Santoso',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Melati 1',
            ])
            ->assertRedirect('/admin/pemilik');

        $pemilik = Pemilik::firstOrFail();

        $this->actingAs($users['admin'])
            ->post('/admin/pasien', [
                'pemilik_id' => $pemilik->id,
                'nama_hewan' => 'Mochi',
                'jenis' => 'Kucing',
                'ras' => 'Persia',
                'jenis_kelamin' => 'Betina',
                'tanggal_lahir' => '2024-01-10',
            ])
            ->assertRedirect('/admin/pasien');

        $pasien = Pasien::firstOrFail();
        $this->assertNotEmpty($pasien->no_rm);
        $this->assertStringStartsWith('RM-', $pasien->no_rm);

        // Pemilik dengan pasien tidak bisa dihapus
        $this->actingAs($users['admin'])
            ->delete('/admin/pemilik/' . $pemilik->id)
            ->assertRedirect('/admin/pemilik')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pemiliks', ['id' => $pemilik->id]);

        // 2. Admin buat kunjungan
        $this->actingAs($users['admin'])
            ->post('/admin/kunjungan', [
                'pasien_id' => $pasien->id,
                'dokter_id' => $users['dokter']->id,
            ])
            ->assertRedirect('/admin/kunjungan');

        $kunjungan = Kunjungan::firstOrFail();

        // Pasien dengan kunjungan tidak bisa dihapus
        $this->actingAs($users['admin'])
            ->delete('/admin/pasien/' . $pasien->id)
            ->assertRedirect('/admin/pasien')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pasiens', ['id' => $pasien->id]);

        // 3. Dokter isi rekam medis multi-layanan + jadwal kontrol
        $this->actingAs($users['dokter'])
            ->post('/dokter/kunjungan/' . $kunjungan->id . '/rekam-medis', [
                'berat_badan' => 3.4,
                'suhu' => 38.5,
                'keluhan' => 'Lesu',
                'diagnosa' => 'Sehat, siap vaksin',
                'layanan' => [$layanan1->nama_layanan, $layanan2->nama_layanan],
                'catatan' => 'Kontrol bulan depan',
                'tanggal_kontrol' => now()->addDays(14)->toDateString(),
                'catatan_kontrol' => 'Vaksin Booster',
            ])
            ->assertRedirect('/dokter/kunjungan/' . $kunjungan->id);

        $rekamMedis = RekamMedis::where('kunjungan_id', $kunjungan->id)->firstOrFail();
        $this->assertCount(2, $rekamMedis->layanans);

        // Dokter edit rekam medis (menggunakan checkbox multi-layanan)
        $this->actingAs($users['dokter'])
            ->put('/dokter/kunjungan/' . $kunjungan->id . '/rekam-medis', [
                'berat_badan' => 3.5,
                'suhu' => 38.4,
                'keluhan' => 'Lesu ringan',
                'diagnosa' => 'Sehat, siap vaksin',
                'layanan' => [$layanan1->nama_layanan, $layanan2->nama_layanan],
                'catatan' => 'Kontrol 2 minggu lagi',
                'tanggal_kontrol' => now()->addDays(14)->toDateString(),
                'catatan_kontrol' => 'Vaksin Booster',
            ])
            ->assertRedirect('/dokter/kunjungan/' . $kunjungan->id);

        // Kunjungan dengan rekam medis tidak bisa dihapus
        $this->actingAs($users['admin'])
            ->delete('/admin/kunjungan/' . $kunjungan->id)
            ->assertRedirect('/admin/kunjungan')
            ->assertSessionHas('error');

        // 4. Admin buat invoice belum bayar lalu tandai lunas
        $this->actingAs($users['admin'])
            ->post('/admin/invoice/' . $kunjungan->id, [
                'metode_pembayaran' => 'tunai',
                'status_pembayaran' => 'belum_bayar',
            ])
            ->assertRedirect('/admin/invoice');

        $invoice = Invoice::firstOrFail();
        $this->assertEquals('belum_bayar', $invoice->status_pembayaran);
        $this->assertEquals(200000.00, (float) $invoice->total_harga);

        $this->actingAs($users['admin'])
            ->from('/admin/invoice/' . $invoice->id)
            ->patch('/admin/invoice/' . $invoice->id . '/lunas', [
                'metode_pembayaran' => 'qris',
            ])
            ->assertRedirect('/admin/invoice/' . $invoice->id);

        $invoice->refresh();
        $this->assertEquals('lunas', $invoice->status_pembayaran);
        $this->assertEquals('qris', $invoice->metode_pembayaran);
        $this->assertNotNull($invoice->tanggal_pembayaran);

        // 5. Owner tidak bisa hapus dokter yang memiliki kunjungan
        $this->actingAs($users['owner'])
            ->delete('/owner/akun/' . $users['dokter']->id)
            ->assertRedirect('/owner/akun')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $users['dokter']->id]);

        // 6. Owner input gaji admin, pengeluaran operasional, cek 20k/pasien dokter, & tutup buku
        $bulan = now()->month;
        $tahun = now()->year;

        $this->actingAs($users['owner'])
            ->post('/owner/laporan-keuangan/gaji-admin', [
                'admin_id' => $users['admin']->id,
                'gaji_bulanan' => 100000,
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->assertSessionHas('success');

        $this->actingAs($users['owner'])
            ->post('/owner/laporan-keuangan/pengeluaran', [
                'tanggal' => now()->toDateString(),
                'kategori' => 'Listrik',
                'jumlah' => 25000,
                'keterangan' => 'Token listrik',
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(1, PengaturanGajiAdmin::count());
        $this->assertEquals(1, PengeluaranOperasional::count());

        // Pendapatan = 200.000, Gaji Dokter (1 pasien * 20.000) = 20.000, Gaji Admin = 100.000, Operasional = 25.000
        // Pendapatan Bersih = 55.000
        $this->actingAs($users['owner'])
            ->post('/owner/laporan-keuangan/tutup-buku', [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->assertSessionHas('success');

        $tutupBuku = TutupBuku::firstOrFail();
        $this->assertEquals(200000.00, (float) $tutupBuku->total_pendapatan);
        $this->assertEquals(20000.00, (float) $tutupBuku->total_gaji_dokter);
        $this->assertEquals(100000.00, (float) $tutupBuku->total_gaji_admin);
        $this->assertEquals(25000.00, (float) $tutupBuku->total_pengeluaran_operasional);
        $this->assertEquals(55000.00, (float) $tutupBuku->pendapatan_bersih);
    }

    public function test_pengaturan_profil_dan_password_berfungsi_untuk_user(): void
    {
        $user = User::factory()->create([
            'role' => 'dokter',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($user)
            ->put('/pengaturan/profil', [
                'name' => 'DRH. Updated Name',
                'email' => 'updated@test.com',
            ])
            ->assertRedirect('/pengaturan');

        $user->refresh();
        $this->assertEquals('DRH. Updated Name', $user->name);
        $this->assertEquals('updated@test.com', $user->email);

        $this->actingAs($user)
            ->put('/pengaturan/password', [
                'current_password' => 'oldpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect('/pengaturan');

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_forgot_and_reset_password_works_with_dummy_email(): void
    {
        $user = User::factory()->create([
            'role' => 'dokter',
            'email' => 'Frischilia@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        $this->get('/forgot-password')->assertOk();

        $this->post('/forgot-password', [
            'email' => 'Frischilia@gmail.com',
        ])->assertSessionHas('status');

        $token = Password::createToken($user);

        $this->get('/reset-password/' . $token . '?email=Frischilia@gmail.com')
            ->assertOk();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'Frischilia@gmail.com',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect('/login');

        $user->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $user->password));
    }

    public function test_cross_doctor_readonly_detail_and_user_photo_cleanup_on_delete(): void
    {
        Storage::fake('public');

        $dokterA = User::factory()->create(['role' => 'dokter', 'name' => 'Drh. A']);
        $dokterB = User::factory()->create(['role' => 'dokter', 'name' => 'Drh. B']);
        $owner = User::factory()->create(['role' => 'owner']);

        $staff = User::factory()->create([
            'role' => 'admin',
            'foto' => 'profil/staff-avatar.png',
        ]);
        Storage::disk('public')->put('profil/staff-avatar.png', 'dummy');

        $pemilik = Pemilik::create(['nama' => 'Siti']);
        $pasien = Pasien::create([
            'pemilik_id' => $pemilik->id,
            'nama_hewan' => 'Milo',
            'jenis' => 'Kucing',
            'jenis_kelamin' => 'Jantan',
        ]);
        $kunjungan = Kunjungan::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokterA->id,
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        // Dokter B bisa membuka detail kunjungan Dokter A dalam mode baca
        $this->actingAs($dokterB)
            ->get('/dokter/kunjungan/' . $kunjungan->id)
            ->assertOk()
            ->assertSee('Mode Baca');

        // Dokter B tetap tidak bisa mengisi/mengedit rekam medis kunjungan milik Dokter A
        $this->actingAs($dokterB)
            ->get('/dokter/kunjungan/' . $kunjungan->id . '/rekam-medis')
            ->assertNotFound();

        // Owner hapus akun staff -> file foto ikut terhapus
        $this->actingAs($owner)
            ->delete('/owner/akun/' . $staff->id)
            ->assertRedirect('/owner/akun');

        Storage::disk('public')->assertMissing('profil/staff-avatar.png');
    }
}
