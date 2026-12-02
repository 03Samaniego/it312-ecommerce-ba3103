<?php

namespace App\Modules\Users\Services;

use App\Contracts\UserServiceInterface;
use App\Models\User;
use App\Modules\Users\Models\Address;
use Illuminate\Support\Facades\Auth;

class UserService implements UserServiceInterface
{
    public function find(int $id): ?User
    {
        return User::find($id);
    }

    public function currentUser(): ?User
    {
        return Auth::user();
    }

    public function getDefaultAddress(int $userId): ?Address
    {
        $default = Address::where('user_id', $userId)
            ->where('is_default', true)
            ->first();

        if ($default) {
            return $default;
        }

        return Address::where('user_id', $userId)
            ->latest('id')
            ->first();
    }
}
