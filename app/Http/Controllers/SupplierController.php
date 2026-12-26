<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Aim 1: add, edit and search suppliers. */
class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $suppliers = Supplier::search($request->query('q'))->orderBy('name')->paginate(15)->withQueryString();

        return view('suppliers.index', ['suppliers' => $suppliers]);
    }

    public function create(): View
    {
        return view('suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        Supplier::create($this->fields($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier added.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.form', ['supplier' => $supplier]);
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->fields($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated.');
    }

    private function fields(SupplierRequest $request): array
    {
        $v = $request->validated();

        return [
            'name'    => trim($v['name']),
            'contact' => trim($v['contact']),
            'address' => trim((string) ($v['address'] ?? '')) ?: null,
        ];
    }
}
