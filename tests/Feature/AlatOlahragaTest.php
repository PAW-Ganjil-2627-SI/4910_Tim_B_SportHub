<?php

namespace Tests\Feature;

use App\Models\AlatOlahraga;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlatOlahragaTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->regularUser = User::factory()->create([
            'role' => 'user',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('alat-olahraga.index'));
        $response->assertRedirect('/login');
    }

    public function test_can_view_index_page_when_authenticated(): void
    {
        $response = $this->actingAs($this->regularUser)->get(route('alat-olahraga.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Alat Olahraga');
    }

    public function test_admin_sees_create_button_and_crud_actions_on_index(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $response = $this->actingAs($this->admin)->get(route('alat-olahraga.index'));
        $response->assertStatus(200);
        $response->assertSee('+ Tambah Alat');
        $response->assertSee(route('alat-olahraga.create'));
        $response->assertSee(route('alat-olahraga.show', $alat->id));
        $response->assertSee(route('alat-olahraga.edit', $alat->id));
        $response->assertSee(route('alat-olahraga.destroy', $alat->id));
        $response->assertSee('name="_method" value="DELETE"', false);
        $response->assertSee('title="Hapus Alat"', false);
        $response->assertDontSee('Mode Penyewa (Akses Katalog)');
    }

    public function test_non_admin_does_not_see_create_or_mutation_buttons_on_index(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $memberUser = User::factory()->create(['role' => 'member']);

        foreach ([$this->regularUser, $memberUser] as $user) {
            $response = $this->actingAs($user)->get(route('alat-olahraga.index'));
            $response->assertStatus(200);
            $response->assertDontSee('+ Tambah Alat');
            $response->assertDontSee(route('alat-olahraga.create'));
            $response->assertSee('Mode Penyewa (Akses Katalog)');
            $response->assertSee(route('alat-olahraga.show', $alat->id));
            $response->assertDontSee(route('alat-olahraga.edit', $alat->id));
            $response->assertDontSee('name="_method" value="DELETE"', false);
            $response->assertDontSee('title="Hapus Alat"', false);
        }
    }

    public function test_regular_user_cannot_view_create_page(): void
    {
        $response = $this->actingAs($this->regularUser)->get(route('alat-olahraga.create'));
        $response->assertStatus(404);
    }

    public function test_admin_can_view_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('alat-olahraga.create'));
        $response->assertStatus(200);
        $response->assertSee('Tambah Alat Olahraga');
    }

    public function test_regular_user_cannot_store_alat_olahraga(): void
    {
        $payload = [
            'nama_alat'  => 'Bola Basket Molten GG7X',
            'kategori'   => 'Bola Basket',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 30000,
            'stok'       => 8,
        ];

        $response = $this->actingAs($this->regularUser)->post(route('alat-olahraga.store'), $payload);
        $response->assertStatus(404);
    }

    public function test_admin_can_store_alat_olahraga(): void
    {
        $payload = [
            'nama_alat'  => 'Bola Basket Molten GG7X',
            'kategori'   => 'Bola Basket',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 30000,
            'stok'       => 8,
        ];

        $response = $this->actingAs($this->admin)->post(route('alat-olahraga.store'), $payload);

        $response->assertRedirect(route('alat-olahraga.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('alat_olahragas', [
            'nama_alat' => 'Bola Basket Molten GG7X',
        ]);
    }

    public function test_validation_fails_when_storing_empty_data(): void
    {
        $response = $this->actingAs($this->admin)->post(route('alat-olahraga.store'), []);

        $response->assertSessionHasErrors(['nama_alat', 'kategori', 'kondisi', 'tarif_sewa', 'stok']);
    }

    public function test_regular_user_cannot_view_edit_page(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $response = $this->actingAs($this->regularUser)->get(route('alat-olahraga.edit', $alat->id));
        $response->assertStatus(404);
    }

    public function test_admin_can_view_edit_page(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $response = $this->actingAs($this->admin)->get(route('alat-olahraga.edit', $alat->id));
        $response->assertStatus(200);
        $response->assertSee('Raket Badminton Yonex');
        $response->assertSee('enctype="multipart/form-data"', false);
        $response->assertSee('name="gambar"', false);
    }

    public function test_regular_user_cannot_update_alat_olahraga(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $payload = [
            'nama_alat'  => 'Raket Badminton Yonex Nanoray Updated',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Sangat Baik',
            'tarif_sewa' => 35000,
            'stok'       => 4,
        ];

        $response = $this->actingAs($this->regularUser)->put(route('alat-olahraga.update', $alat->id), $payload);
        $response->assertStatus(404);
    }

    public function test_admin_can_update_alat_olahraga(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Raket Badminton Yonex',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 25000,
            'stok'       => 5,
        ]);

        $payload = [
            'nama_alat'  => 'Raket Badminton Yonex Nanoray Updated',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Sangat Baik',
            'tarif_sewa' => 35000,
            'stok'       => 4,
        ];

        $response = $this->actingAs($this->admin)->put(route('alat-olahraga.update', $alat->id), $payload);

        $response->assertRedirect(route('alat-olahraga.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('alat_olahragas', [
            'id' => $alat->id,
            'nama_alat' => 'Raket Badminton Yonex Nanoray Updated',
        ]);
    }

    public function test_regular_user_cannot_delete_alat_olahraga(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Matras Yoga Kettler',
            'kategori'   => 'Fitness & Gym',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 15000,
            'stok'       => 3,
        ]);

        $response = $this->actingAs($this->regularUser)->delete(route('alat-olahraga.destroy', $alat->id));
        $response->assertStatus(404);
    }

    public function test_admin_can_delete_alat_olahraga(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Matras Yoga Kettler',
            'kategori'   => 'Fitness & Gym',
            'kondisi'    => 'Baik',
            'tarif_sewa' => 15000,
            'stok'       => 3,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('alat-olahraga.destroy', $alat->id));

        $response->assertRedirect(route('alat-olahraga.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('alat_olahragas', [
            'id' => $alat->id,
        ]);
    }

    public function test_regular_user_can_view_show_page(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Shuttlecock Yonex Aerosensa',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baru',
            'tarif_sewa' => 10000,
            'stok'       => 20,
        ]);

        $response = $this->actingAs($this->regularUser)->get(route('alat-olahraga.show', $alat->id));
        $response->assertStatus(200);
        $response->assertSee('Shuttlecock Yonex Aerosensa');
    }

    public function test_admin_can_view_show_page(): void
    {
        $alat = AlatOlahraga::create([
            'nama_alat'  => 'Shuttlecock Yonex Aerosensa',
            'kategori'   => 'Bulu Tangkis',
            'kondisi'    => 'Baru',
            'tarif_sewa' => 10000,
            'stok'       => 20,
        ]);

        $response = $this->actingAs($this->admin)->get(route('alat-olahraga.show', $alat->id));
        $response->assertStatus(200);
        $response->assertSee('Shuttlecock Yonex Aerosensa');
    }

    public function test_authenticated_user_can_access_team_placeholders(): void
    {
        $responseLapangan = $this->actingAs($this->regularUser)->get('/lapangan');
        $responseLapangan->assertStatus(200);
        $responseLapangan->assertSee('Manajemen Lapangan & Area', false);

        $responseMember = $this->actingAs($this->regularUser)->get('/member');
        $responseMember->assertStatus(200);
        $responseMember->assertSee('Manajemen Pelanggan & Member');

        $responseInstruktur = $this->actingAs($this->regularUser)->get('/instruktur');
        $responseInstruktur->assertStatus(200);
        $responseInstruktur->assertSee('Direktori Instruktur & Coach');
    }

    public function test_guest_is_redirected_from_placeholders(): void
    {
        $this->get('/lapangan')->assertRedirect('/login');
        $this->get('/member')->assertRedirect('/login');
        $this->get('/instruktur')->assertRedirect('/login');
    }
}
