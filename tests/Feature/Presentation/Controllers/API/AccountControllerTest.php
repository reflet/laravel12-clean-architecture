<?php

namespace Tests\Feature\Presentation\Controllers\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_empty_list_initially(): void
    {
        $response = $this->getJson('/api/accounts');
        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);
    }

    public function test_register_and_show_user(): void
    {
        $register = $this->postJson('/api/accounts/register', [
            'email' => 'feature1@example.com',
            'password' => 'Password123',
            'name' => 'Feature One',
        ]);

        $register->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'feature1@example.com')
            ->assertJsonPath('data.name', 'Feature One')
            ->assertJsonStructure([
                'data' => ['id', 'email', 'name', 'createdAt'],
            ]);

        $userId = $register->json('data.id');

        $show = $this->getJson("/api/accounts/{$userId}");
        $show->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $userId)
            ->assertJsonPath('data.email', 'feature1@example.com')
            ->assertJsonPath('data.name', 'Feature One');
    }

    public function test_update_user(): void
    {
        $created = $this->postJson('/api/accounts/register', [
            'email' => 'update@example.com',
            'password' => 'Password123',
            'name' => 'Before',
        ])->assertCreated();

        $userId = $created->json('data.id');

        $update = $this->putJson("/api/accounts/{$userId}", [
            'name' => 'After',
            'email' => 'updated@example.com',
        ]);

        $update->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $userId)
            ->assertJsonPath('data.name', 'After')
            ->assertJsonPath('data.email', 'updated@example.com');
    }

    public function test_change_password_success_and_wrong_password_fails(): void
    {
        $created = $this->postJson('/api/accounts/register', [
            'email' => 'pwd@example.com',
            'password' => 'OldPassword1',
            'name' => 'Pwd',
        ])->assertCreated();

        $userId = $created->json('data.id');

        // Success
        $ok = $this->postJson('/api/accounts/password/change', [
            'user_id' => $userId,
            'current_password' => 'OldPassword1',
            'new_password' => 'NewPassword2',
        ]);
        $ok->assertOk()->assertJsonPath('success', true);

        // Wrong current password
        $ng = $this->postJson('/api/accounts/password/change', [
            'user_id' => $userId,
            'current_password' => 'WrongPassword',
            'new_password' => 'AnotherPassword3',
        ]);
        $ng->assertStatus(400)->assertJsonPath('success', false);
    }

    public function test_delete_user_and_not_found_afterwards(): void
    {
        $created = $this->postJson('/api/accounts/register', [
            'email' => 'del@example.com',
            'password' => 'Password123',
            'name' => 'ToDelete',
        ])->assertCreated();

        $userId = $created->json('data.id');

        $del = $this->deleteJson("/api/accounts/{$userId}");
        $del->assertOk()->assertJsonPath('success', true);

        $this->getJson("/api/accounts/{$userId}")
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }
}
