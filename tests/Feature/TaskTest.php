<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->post('/tasks')->assertRedirect('/login');
        $this->get('/tasks/1/edit')->assertRedirect('/login');
        $this->put('/tasks/1')->assertRedirect('/login');
        $this->delete('/tasks/1')->assertRedirect('/login');
    }

    public function test_users_can_register_log_out_and_log_back_in(): void
    {
        $this->post('/register', [
            'name' => 'Akun Uji',
            'email' => 'uji@example.com',
            'password' => 'sandi-uji-2026',
            'password_confirmation' => 'sandi-uji-2026',
        ])->assertRedirect('/');
        $this->get('/')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest('web');

        $this->post('/login', [
            'email' => 'uji@example.com',
            'password' => 'sandi-uji-2026',
        ])->assertRedirect('/');
        $this->assertAuthenticated('web');
    }

    public function test_the_owner_can_create_edit_update_and_delete_a_task(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertSee('Belum ada tugas');

        $this->post('/tasks', [
            'name' => 'Kerjakan TP',
            'description' => 'Buat fitur CRUD.',
            'status' => 'completed',
        ])->assertRedirect('/')->assertSessionHas('success', 'Tugas berhasil ditambahkan.');

        $task = $user->tasks()->sole();
        $this->assertSame('pending', $task->status);
        $this->get('/')->assertSee('Kerjakan TP')->assertSee('Buat fitur CRUD.')->assertSee('pending');
        $this->get("/tasks/{$task->id}/edit")->assertOk()->assertSee('Kerjakan TP');

        $this->put("/tasks/{$task->id}", [
            'name' => 'Kumpulkan TP',
            'description' => 'Fitur CRUD selesai.',
            'status' => 'completed',
        ])->assertRedirect('/')->assertSessionHas('success', 'Tugas berhasil diperbarui.');

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => 'Kumpulkan TP', 'status' => 'completed']);
        $this->delete("/tasks/{$task->id}")->assertRedirect('/')->assertSessionHas('success', 'Tugas berhasil dihapus.');
        $this->assertModelMissing($task);
    }

    public function test_validation_and_account_ownership_are_enforced(): void
    {
        $owner = User::factory()->create();
        $task = $owner->tasks()->create(['name' => 'Tugas privat', 'description' => 'Hanya untuk pemilik.']);
        $this->actingAs(User::factory()->create());

        $this->get('/')->assertDontSee('Tugas privat');
        $this->get("/tasks/{$task->id}/edit")->assertNotFound();
        $this->put("/tasks/{$task->id}", [
            'name' => 'Tugas baru',
            'description' => 'Deskripsi baru',
            'status' => 'completed',
        ])->assertNotFound();
        $this->delete("/tasks/{$task->id}")->assertNotFound();
        $this->assertModelExists($task);

        $this->from('/')->post('/tasks', ['name' => ' ', 'description' => ''])
            ->assertRedirect('/')->assertSessionHasErrors(['name', 'description']);

        $this->actingAs($owner)->put("/tasks/{$task->id}", [
            'name' => $task->name,
            'description' => $task->description,
            'status' => 'invalid',
        ])->assertSessionHasErrors('status');
        $this->assertSame('pending', $task->refresh()->status);
    }
}
