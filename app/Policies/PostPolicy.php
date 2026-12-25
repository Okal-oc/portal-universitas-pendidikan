<?php

namespace App\Policies;

class PostPolicy extends PortalModulePolicy
{
    protected function moduleName(): string
    {
        return 'posts';
    }
}
