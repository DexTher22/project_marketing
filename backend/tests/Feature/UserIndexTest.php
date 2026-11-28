<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_receive_401_when_requesting_the_user_list(): void
    {
        $this->getJson('/api/users')->assertUnauthorized();
    }

    public function test_guests_receive_json_401_even_without_an_accept_header(): void
    {
        $this->get('/api/users')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_creators_receive_403_when_requesting_the_user_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/api/users')->assertForbidden();
    }

    public function test_admins_receive_a_paginated_user_list_without_credentials(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(20)->create();

        $response = $this->actingAs($admin)->getJson('/api/users');

        $response->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('data.0.id', $admin->id)
            ->assertJsonPath('data.0.email', $admin->email)
            ->assertJsonPath('data.0.role', 'admin')
            ->assertJsonPath('meta.total', 21)
            ->assertJsonPath('meta.per_page', 20);
        $this->assertSame(
            ['id', 'email', 'role', 'is_active', 'email_verified_at', 'created_at', 'updated_at'],
            array_keys($response->json('data.0')),
        );
    }

    public function test_the_second_page_returns_the_remaining_users_in_id_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(20)->create();
        $lastUserId = User::query()->max('id');

        $this->actingAs($admin)->getJson('/api/users?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $lastUserId)
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_user_passwords_are_hashed_and_privileged_attributes_are_guarded(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $user->fill(['role' => 'admin', 'is_active' => false])->save();

        $this->assertSame('creator', $user->fresh()->role);
        $this->assertTrue($user->fresh()->is_active);
        $this->assertTrue(Hash::check('password', $originalPassword));
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }
}
