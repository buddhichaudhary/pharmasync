<?php

/*
| RBAC (Role-Based Access Control): one place that says which role can do what.
| Routes use  ->middleware('permission:medicines.manage')  and views use  auth()->user()->hasPermission('...').
| To give a role a new right, add the role name to the list below. Nothing else changes.
*/
return [
    'roles' => [
        'admin'      => 'Owner or head office. Sees all pharmacies.',
        'pharmacist' => 'Branch pharmacist. Own pharmacy only.',
        'cashier'    => 'Counter staff. Own pharmacy only.',
    ],

    // permission => [label, roles that have it, status of the screen]
    'permissions' => [
        'users.manage'          => ['Manage users',                               ['admin'],                           'Built'],
        'pharmacies.manage'     => ['Manage pharmacies',                          ['admin'],                           'Built'],
        'medicines.manage'      => ['Add, edit and search medicines',             ['admin', 'pharmacist'],             'Built'],
        'suppliers.manage'      => ['Add, edit and search suppliers',             ['admin', 'pharmacist'],             'Built'],
        'purchases.manage'      => ['Record purchases (stock in)',                ['admin', 'pharmacist'],             'Built'],
        'stock.manage'          => ['View stock, set min/max levels, alerts',     ['admin', 'pharmacist'],             'Built'],
        'sales.create'          => ['Make a sale and print the invoice',          ['admin', 'pharmacist', 'cashier'],  'Planned'],
        'forecast.view'         => ['View seasonal forecast',                     ['admin', 'pharmacist'],             'Planned'],
        'redistribution.decide' => ['Approve or reject redistribution',           ['admin'],                           'Planned'],
        'settings.manage'       => ['Change system settings',                     ['admin'],                           'Planned'],
    ],
];
