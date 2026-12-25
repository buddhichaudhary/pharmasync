<?php

namespace App\Http\Controllers;

use App\Http\Requests\PharmacyRequest;
use App\Models\Pharmacy;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** FR-04: the Admin manages pharmacies. */
class PharmacyController extends Controller
{
    public function index(): View
    {
        return view('pharmacies.index', ['pharmacies' => Pharmacy::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('pharmacies.form', [
            'pharmacy' => new Pharmacy(['is_active' => true, 'in_redistribution' => true]),
        ]);
    }

    public function store(PharmacyRequest $request): RedirectResponse
    {
        Pharmacy::create($this->fields($request));

        return redirect()->route('pharmacies.index')->with('success', 'Pharmacy added.');
    }

    public function edit(Pharmacy $pharmacy): View
    {
        return view('pharmacies.form', ['pharmacy' => $pharmacy]);
    }

    public function update(PharmacyRequest $request, Pharmacy $pharmacy): RedirectResponse
    {
        $pharmacy->update($this->fields($request));

        return redirect()->route('pharmacies.index')->with('success', 'Pharmacy updated.');
    }

    private function fields(PharmacyRequest $request): array
    {
        return [
            'name'              => trim($request->validated('name')),
            'address'           => trim((string) $request->validated('address')),
            'phone'             => trim((string) $request->validated('phone')),
            'is_active'         => $request->boolean('is_active'),
            'in_redistribution' => $request->boolean('in_redistribution'),
        ];
    }
}
