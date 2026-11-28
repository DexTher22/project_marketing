<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    /**
     * @return LengthAwarePaginator<int, User>
     */
    public function paginate(): LengthAwarePaginator
    {
        return User::query()
            ->select(['id', 'email', 'role', 'is_active', 'email_verified_at', 'created_at', 'updated_at'])
            ->orderBy('id')
            ->paginate(20);
    }
}
