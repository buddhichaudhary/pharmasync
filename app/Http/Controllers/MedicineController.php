<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicineRequest;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Aim 1: add, edit and search medicines. Medicines are deactivated, never deleted (BR-01). */
class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $medicines = Medicine::with('category')
            ->search($request->query('q'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', (int) $request->query('category')))
            ->when($request->query('status') === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->query('status') === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('medicines.index', ['medicines' => $medicines, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('medicines.form', [
            'medicine' => new Medicine(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(MedicineRequest $request): RedirectResponse
    {
        Medicine::create($this->fields($request) + ['is_active' => true]);

        return redirect()->route('medicines.index')->with('success', 'Medicine added.');
    }

    public function edit(Medicine $medicine): View
    {
        return view('medicines.form', ['medicine' => $medicine, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(MedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $medicine->update($this->fields($request));

        return redirect()->route('medicines.index')->with('success', 'Medicine updated.');
    }

    public function toggle(Medicine $medicine): RedirectResponse
    {
        $medicine->update(['is_active' => !$medicine->is_active]);

        return back()->with('success', $medicine->is_active ? 'Medicine activated.' : 'Medicine deactivated.');
    }

    private function fields(MedicineRequest $request): array
    {
        $v = $request->validated();

        return [
            'category_id'   => $v['category_id'],
            'name'          => trim($v['name']),
            'generic_name'  => trim((string) ($v['generic_name'] ?? '')) ?: null,
            'dosage_form'   => trim($v['dosage_form']),
            'strength'      => trim($v['strength']),
            'unit'          => trim($v['unit']),
            'selling_price' => $v['selling_price'],
        ];
    }
}
