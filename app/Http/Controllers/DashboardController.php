<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, StockService $stock): View
    {
        $user = $request->user();

        // [icon, title, description, route name or null (null = coming soon), colour, roles that see it]
        $tiles = [
            ['bi-people',           'Users',                 'Add staff, assign roles, deactivate accounts.', 'users.index',      '',      ['admin']],
            ['bi-shop',             'Pharmacies',            'Manage branches and redistribution status.',    'pharmacies.index', '',      ['admin']],
            ['bi-capsule',          'Medicines & Suppliers', 'Catalogue, search and supplier records.',       'medicines.index',               '',      ['admin', 'pharmacist']],
            ['bi-boxes',            'Inventory & Purchases', 'Stock levels, receipts and low-stock alerts.',  'stock.index',               '',      ['admin', 'pharmacist']],
            ['bi-receipt',          'Sales & Billing',       'Create sales and print invoices.',              null,               'green', ['admin', 'pharmacist', 'cashier']],
            ['bi-hourglass-split',  'Expiry Monitoring',     'Batches that are near or past expiry.',         null,               '',      ['admin', 'pharmacist']],
            ['bi-arrow-left-right', 'Stock Redistribution',  'Review transfer recommendations.',              null,               'green', ['admin', 'pharmacist']],
            ['bi-graph-up-arrow',   'Demand Forecasting',    'Seasonal stock-up suggestions.',                null,               'green', ['admin', 'pharmacist']],
        ];

        $tiles = array_filter($tiles, fn (array $t): bool => in_array($user->role, $t[5], true));

        $lowStock = $user->hasPermission('stock.manage') ? $stock->lowStockCountFor($user) : 0;

        return view('dashboard', ['tiles' => $tiles, 'lowStock' => $lowStock]);
    }
}
