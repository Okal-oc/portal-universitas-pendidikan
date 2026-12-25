<?php

namespace App\Policies;

abstract class AdminOnlyPolicy extends PortalModulePolicy
{
    protected function moduleName(): string
    {
        return 'admin_only';
    }
}
