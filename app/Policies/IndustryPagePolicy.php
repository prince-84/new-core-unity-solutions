<?php

namespace App\Policies;

class IndustryPagePolicy extends BaseResourcePolicy
{
    protected function permissionPrefix(): string
    {
        return 'pages';
    }
}
