<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProjectRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_can_change_its_password_after_confirming_the_old_password(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $index => $role) {
            $user = $this->makeUser($role, "user{$index}@example.com");

            $passwordPage = $this->actingAs($user)->get(route('password.edit'))
                ->assertOk()
                ->assertSee('Ganti Password');

            $passwordPage->assertSee(match ($role) {
                'admin' => 'Manajemen Dokter',
                'dokter' => 'Jadwal Periksa',
                default => 'Pendaftaran Periksa',
            });

            $this->put(route('password.update'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
                ->assertRedirect(route('password.edit'))
                ->assertSessionHas('success', 'Password berhasil diperbarui.');

            $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        }

        $user = $this->makeUser('pasien', 'wrong-password@example.com');
        $this->actingAs($user)
            ->from(route('password.edit'))
            ->put(route('password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'another-password',
                'password_confirmation' => 'another-password',
            ])
            ->assertRedirect(route('password.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_patient_can_view_its_examination_details_but_not_another_patients_registration(): void
    {
        $patient = $this->makeUser('pasien', 'patient@example.com');
        $otherPatient = $this->makeUser('pasien', 'other@example.com');
        $doctor = $this->makeUser('dokter', 'doctor@example.com');
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $doctor->update(['id_poli' => $poli->id]);
        $schedule = JadwalPeriksa::create([
            'id_dokter' => $doctor->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'status' => true,
        ]);
        $ownRegistration = $this->makeRegistration($patient, $schedule);
        $otherRegistration = $this->makeRegistration($otherPatient, $schedule);
        $medicine = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Tablet',
            'stok' => 3,
            'harga' => 5000,
        ]);
        $examination = Periksa::create([
            'id_daftar_poli' => $ownRegistration->id,
            'tgl_periksa' => now(),
            'catatan' => 'Istirahat yang cukup.',
            'biaya_periksa' => 155000,
        ]);
        DetailPeriksa::create([
            'id_periksa' => $examination->id,
            'id_obat' => $medicine->id,
        ]);

        $this->actingAs($patient)
            ->get(route('pasien.riwayat-pendaftaran.show', $ownRegistration->id))
            ->assertOk()
            ->assertSee('Dokter')
            ->assertSee(Carbon::parse($ownRegistration->tanggal_jadwal)->format('d/m/Y'))
            ->assertSee('Istirahat yang cukup.')
            ->assertSee('Paracetamol')
            ->assertSee('155.000');

        $this->get(route('pasien.riwayat-pendaftaran.show', $otherRegistration->id))
            ->assertNotFound();
    }

    public function test_admin_can_export_all_three_management_datasets_as_excel_and_pdf(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.com');

        $this->actingAs($admin);

        foreach (['dokter', 'pasien', 'obat'] as $type) {
            $this->get(route('admin.exports.excel', $type))
                ->assertOk()
                ->assertHeader('content-disposition');

            $this->get(route('admin.exports.pdf', $type))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf')
                ->assertHeader('content-disposition');
        }
    }

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'nama' => ucfirst($role),
            'alamat' => 'Jl. Sehat',
            'no_hp' => '08123456789',
            'role' => $role,
            'email' => $email,
            'password' => 'old-password',
        ]);
    }

    private function makeRegistration(User $patient, JadwalPeriksa $schedule): DaftarPoli
    {
        return DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $schedule->id,
            'tanggal_jadwal' => now()->addWeek()->toDateString(),
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
    }
}
