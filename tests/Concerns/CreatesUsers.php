<?php

namespace Tests\Concerns;

use App\Models\User;

trait CreatesUsers
{
    protected function makePlayer(): User
    {
        return User::factory()->create();
    }

    protected function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        return $admin;
    }
}
