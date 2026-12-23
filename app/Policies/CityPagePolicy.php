<?php

namespace App\Policies;

class CityPagePolicy extends BaseResourcePolicy
{
    /**
     * City pages are pages, so they reuse the existing pages
     * permissions (view_pages, edit_pages, ...) -- no new
     * permissions to seed, and whoever can edit Pages can edit City.
     * Super Admin passes everything through Gate::before anyway.
     */
    protected function permissionPrefix(): string
    {
        return 'pages';
    }
}
