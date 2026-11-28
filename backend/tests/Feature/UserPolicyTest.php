<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    /**
     * @return array<string, array{string, bool, bool}>
     */
    public static function userPermissions(): array
    {
        return [
            'active admin' => ['admin', true, true],
            'inactive admin' => ['admin', false, false],
            'creator' => ['creator', true, false],
            'advertiser' => ['advertiser', true, false],
        ];
    }

    #[DataProvider('userPermissions')]
    public function test_only_active_admins_can_view_all_users(string $role, bool $isActive, bool $allowed): void
    {
        $user = User::factory()->make(['role' => $role, 'is_active' => $isActive]);

        $this->assertSame($allowed, Gate::forUser($user)->allows('viewAny', User::class));
    }
}
