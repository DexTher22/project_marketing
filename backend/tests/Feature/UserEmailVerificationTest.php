<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserEmailVerificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_email_verification_activates_a_new_account(): void
    {
        $this->freezeTime();
        $user = User::factory()->unverified()->create();

        $verified = $user->markEmailAsVerified();

        $this->assertTrue($verified);
        $this->assertInstanceOf(MustVerifyEmail::class, $user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
            'email_verified_at' => now()->toDateTimeString(),
        ]);
    }

    public function test_repeated_verification_does_not_reactivate_a_disabled_verified_account(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $verified = $user->markEmailAsVerified();

        $this->assertFalse($verified);
        $this->assertFalse($user->fresh()->is_active);
    }
}
