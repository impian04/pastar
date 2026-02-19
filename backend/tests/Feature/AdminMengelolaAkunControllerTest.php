<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AdminMengelolaAkunControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman daftar akun dapat diakses oleh admin.
     */
    public function test_admin_can_access_user_list_page()
    {
        $admin = User::factory()->create(['UserRole' => 'Admin']);
        $this->actingAs($admin);

        $response = $this->get('/admin/users');
        $response->assertStatus(200);
        $response->assertViewIs('admin.users.index'); // pastikan nama view benar
    }

    /**
     * Test admin dapat melihat daftar akun pengguna.
     */
    public function test_admin_can_view_user_list()
    {
        $admin = User::factory()->create(['UserRole' => 'Admin']);
        $this->actingAs($admin);

        $response = $this->get('/admin/users');
        $response->assertStatus(200);

        $users = User::factory()->count(5)->create();
        $response->assertViewHas('users', $users); // pastikan variabel view 'users' ada
    }

    /**
     * Test admin dapat memperbarui data akun pengguna.
     */
    public function test_admin_can_update_user_account()
    {
        $admin = User::factory()->create(['UserRole' => 'Admin']);
        $this->actingAs($admin);

        $user = User::factory()->create();
        $updateData = ['UserNama' => 'Updated Name'];

        $response = $this->put("/admin/users/{$user->id}", $updateData);
        $response->assertStatus(302); // redirect status
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'UserNama' => 'Updated Name',
        ]);
    }

    /**
     * Test admin dapat menghapus akun pengguna.
     */
    public function test_admin_can_delete_user_account()
    {
        $admin = User::factory()->create(['UserRole' => 'Admin']);
        $this->actingAs($admin);

        $user = User::factory()->create();

        $response = $this->delete("/admin/users/{$user->id}");
        $response->assertStatus(302); // redirect status
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
