<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserDatabaseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_users_are_inactive_and_unverified_by_default(): void
    {
        $user = new User;
        $user->forceFill([
            'email' => 'creator@example.com',
            'password' => 'test-password',
            'role' => 'creator',
        ]);

        $user->save();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'creator',
            'is_active' => false,
            'email_verified_at' => null,
        ]);
        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_users_cannot_share_an_email_address(): void
    {
        User::factory()->create(['email' => 'creator@example.com']);

        $this->expectException(QueryException::class);

        User::factory()->create(['email' => 'creator@example.com']);
    }

    public function test_unverified_factory_users_are_inactive(): void
    {
        $user = User::factory()->unverified()->create();

        $this->assertFalse($user->is_active);
        $this->assertNull($user->email_verified_at);
        $this->assertSame('creator', $user->role);
    }

    public function test_verified_factory_users_are_active(): void
    {
        $user = User::factory()->create();

        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->email_verified_at);
    }
}
