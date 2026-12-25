<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // [icon, title, description, route name or null (null = coming soon), colour, roles that see it]
        $tiles = [
            ['bi-people',           'Users',                 'Add staff, assign roles, deactivate accounts.', 'users.index',      '',      ['admin']],
            ['bi-shop',             'Pharmacies',            'Manage branches and redistribution status.',    'pharmacies.index', '',      ['admin']],
            ['bi-capsule',          'Medicines & Suppliers', 'Catalogue, search and supplier records.',       null,               '',      ['admin', 'pharmacist']],
            ['bi-boxes',            'Inventory & Purchases', 'Stock levels, receipts and low-stock alerts.',  null,               '',      ['admin', 'pharmacist']],
            ['bi-receipt',          'Sales & Billing',       'Create sales and print invoices.',              null,               'green', ['admin', 'pharmacist', 'cashier']],
            ['bi-hourglass-split',  'Expiry Monitoring',     'Batches that are near or past expiry.',         null,               '',      ['admin', 'pharmacist']],
            ['bi-arrow-left-right', 'Stock Redistribution',  'Review transfer recommendations.',              null,               'green', ['admin', 'pharmacist']],
            ['bi-graph-up-arrow',   'Demand Forecasting',    'Seasonal stock-up suggestions.',                null,               'green', ['admin', 'pharmacist']],
        ];

        $tiles = array_filter($tiles, fn (array $t): bool => in_array($user->role, $t[5], true));

        return view('dashboard', ['tiles' => $tiles]);
    }
}
