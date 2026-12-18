<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlumniPortalTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    // PNG 1x1 asli, supaya tes tidak butuh ekstensi GD
    private function png(string $nama = 'a.png', int $tambahanByte = 0): UploadedFile
    {
        $isi = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nama, $isi.str_repeat('0', $tambahanByte));
    }

    private function dataAlumni(array $ubah = []): array
    {
        return array_merge([
            'nim' => '2023123456', 'nama' => 'Tono Wijaya', 'prodi' => 'Manajemen',
            'angkatan' => 2023, 'status' => 'menunggu',
        ], $ubah);
    }

    public function test_halaman_publik_bisa_dibuka(): void
    {
        $this->seed();
        $this->get('/')->assertOk();
        $this->get('/direktori-alumni')->assertOk()->assertSee('Budi Santoso');
        $this->get('/direktori-alumni/2019123456')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_register_membuat_user_alumni_dengan_password_ter_hash(): void
    {
        $this->post('/register', [
            'name' => 'Ani', 'email' => 'ani@mail.com',
            'password' => 'rahasia1', 'password_confirmation' => 'rahasia1',
            'role' => 'admin', // upaya menaikkan role sendiri harus diabaikan
        ])->assertRedirect('/login');

        $u = User::where('email', 'ani@mail.com')->first();
        $this->assertSame('alumni', $u->role);
        $this->assertNotSame('rahasia1', $u->password);
    }

    public function test_register_validasi(): void
    {
        $this->post('/register', ['name' => '', 'email' => 'salah', 'password' => '123'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_logout_dan_redirect_sesuai_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'sandi123']);
        $this->post('/login', ['email' => $admin->email, 'password' => 'sandi123'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $alumni = User::factory()->create(['role' => 'alumni', 'password' => 'sandi123']);
        $this->post('/login', ['email' => $alumni->email, 'password' => 'sandi123'])->assertRedirect('/direktori-alumni');
    }

    public function test_login_gagal(): void
    {
        $u = $this->user('alumni');
        $this->from('/login')->post('/login', ['email' => $u->email, 'password' => 'salah'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kelola/alumni')->assertRedirect('/login');
        $this->post('/kelola/alumni', $this->dataAlumni())->assertRedirect('/login');
    }

    public function test_alumni_ditolak_403_di_area_staf(): void
    {
        $this->actingAs($this->user('alumni'));
        $this->get('/dashboard')->assertForbidden();
        $this->get('/kelola/alumni')->assertForbidden();
        $this->post('/kelola/alumni', $this->dataAlumni())->assertForbidden();
        $this->get('/kelola/pengguna')->assertForbidden();
        $this->assertDatabaseCount('alumni', 0);
    }

    public function test_petugas_bisa_create_read_update_tapi_tidak_delete(): void
    {
        $this->actingAs($this->user('petugas'));

        $this->get('/dashboard')->assertOk();
        $this->get('/kelola/alumni/tambah')->assertOk();
        $this->post('/kelola/alumni', $this->dataAlumni())->assertRedirect('/kelola/alumni');
        $this->assertDatabaseHas('alumni', ['nim' => '2023123456']);

        $this->get('/kelola/alumni')->assertOk()->assertSee('Tono Wijaya');
        $this->get('/kelola/alumni/2023123456/edit')->assertOk();

        $this->put('/kelola/alumni/2023123456', $this->dataAlumni(['nama' => 'Tono Baru']))
            ->assertRedirect('/kelola/alumni');
        $this->assertDatabaseHas('alumni', ['nama' => 'Tono Baru']);

        $this->delete('/kelola/alumni/2023123456')->assertForbidden();
        $this->assertDatabaseHas('alumni', ['nim' => '2023123456']);
        $this->get('/kelola/pengguna')->assertForbidden();
    }

    public function test_admin_bisa_delete_dan_kelola_pengguna(): void
    {
        $this->actingAs($admin = $this->user('admin'));
        Alumni::create($this->dataAlumni());

        $this->delete('/kelola/alumni/2023123456')->assertRedirect('/kelola/alumni');
        $this->assertDatabaseMissing('alumni', ['nim' => '2023123456']);

        $target = $this->user('alumni');
        $this->get('/kelola/pengguna')->assertOk();
        $this->patch("/kelola/pengguna/{$target->id}", ['role' => 'petugas']);
        $this->assertSame('petugas', $target->fresh()->role);

        $this->patch("/kelola/pengguna/{$admin->id}", ['role' => 'alumni']);
        $this->assertSame('admin', $admin->fresh()->role);

        $this->patch("/kelola/pengguna/{$target->id}", ['role' => 'dewa'])->assertSessionHasErrors('role');
    }

    public function test_validasi_form_alumni(): void
    {
        $this->actingAs($this->user('admin'));
        Alumni::create($this->dataAlumni());

        $this->post('/kelola/alumni', [])->assertSessionHasErrors(['nim', 'nama', 'prodi', 'angkatan', 'status']);
        $this->post('/kelola/alumni', $this->dataAlumni())->assertSessionHasErrors('nim'); // NIM duplikat
        $this->post('/kelola/alumni', $this->dataAlumni(['nim' => '2023999999', 'prodi' => 'Prodi Palsu']))->assertSessionHasErrors('prodi');
        $this->post('/kelola/alumni', $this->dataAlumni(['nim' => '2023999999', 'angkatan' => 1990]))->assertSessionHasErrors('angkatan');

        // update dengan NIM sendiri tidak dianggap duplikat
        $this->put('/kelola/alumni/2023123456', $this->dataAlumni())->assertSessionHasNoErrors();
    }

    public function test_upload_foto_valid_tersimpan_dan_terhapus_saat_alumni_dihapus(): void
    {
        Storage::fake('foto');
        $this->actingAs($this->user('admin'));

        $this->post('/kelola/alumni', $this->dataAlumni(['foto' => $this->png()]));
        $foto = Alumni::first()->foto;
        Storage::disk('foto')->assertExists($foto);

        $this->delete('/kelola/alumni/2023123456');
        Storage::disk('foto')->assertMissing($foto);
    }

    public function test_upload_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('foto');
        $this->actingAs($this->user('admin'));
        $this->post('/kelola/alumni', $this->dataAlumni(['foto' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('foto');
        $this->post('/kelola/alumni', $this->dataAlumni(['foto' => $this->png('besar.png', 3 * 1024 * 1024)]))
            ->assertSessionHasErrors('foto');
    }

    public function test_data_belum_terverifikasi_disembunyikan_dari_publik(): void
    {
        Alumni::create($this->dataAlumni());
        $this->get('/direktori-alumni')->assertDontSee('Tono Wijaya');
        $this->get('/direktori-alumni/2023123456')->assertNotFound();

        $this->actingAs($this->user('petugas'));
        $this->get('/direktori-alumni/2023123456')->assertOk();
        $this->patch('/kelola/alumni/2023123456/verifikasi');
        $this->assertSame('terverifikasi', Alumni::first()->status);
    }

    public function test_pencarian_dan_filter_direktori(): void
    {
        $this->seed();
        $this->get('/direktori-alumni?q=Budi')->assertSee('Budi Santoso')->assertDontSee('Maya Putri');
        $this->get('/direktori-alumni?prodi=Sistem+Informasi')->assertSee('Maya Putri')->assertDontSee('Budi Santoso');
    }

    public function test_input_html_di_escape(): void
    {
        Alumni::create($this->dataAlumni(['nama' => '<script>alert(1)</script>', 'status' => 'terverifikasi']));
        $this->get('/direktori-alumni')->assertDontSee('<script>alert(1)</script>', false);
    }
}
