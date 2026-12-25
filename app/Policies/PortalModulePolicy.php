<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class PortalModulePolicy
{
    abstract protected function moduleName(): string;

    public function viewAny(User $user): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function view(User $user, Model $record): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function create(User $user): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function update(User $user, Model $record): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function restore(User $user, Model $record): bool
    {
        return $user->canManageModule($this->moduleName());
    }

    public function forceDelete(User $user, Model $record): bool
    {
        return $user->canManageModule($this->moduleName());
    }
}
