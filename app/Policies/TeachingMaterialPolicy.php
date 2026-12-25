<?php

namespace App\Policies;

class TeachingMaterialPolicy extends PortalModulePolicy
{
    protected function moduleName(): string
    {
        return 'teaching_materials';
    }
}
