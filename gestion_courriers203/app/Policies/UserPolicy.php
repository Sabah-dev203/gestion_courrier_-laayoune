<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * ADMIN فقط يقدر يشوف المستخدمين
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * ADMIN فقط يقدر يضيف مستخدمين
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * ADMIN فقط يقدر يعدل ويحذف
     */
    public function update(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role === 'admin' && $user->id !== $model->id;
    }
}