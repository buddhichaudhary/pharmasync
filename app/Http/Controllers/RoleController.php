<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Shows the RBAC matrix from config/rbac.php (read-only, Admin only). */
class RoleController extends Controller
{
    public function __invoke(): View
    {
        return view('roles.index', ['roles' => config('rbac.roles'), 'permissions' => config('rbac.permissions')]);
    }
}
