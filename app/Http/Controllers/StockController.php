<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockLevelRequest;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\StockBatch;
use App\Models\StockLevel;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Aim 2: stock on hand, minimum and maximum levels, low-stock alerts. */
class StockController extends Controller
{
    public function index(Request $request, StockService $stock): View
    {
        $pharmacyId = $this->pharmacyId($request, $request->query('pharmacy_id'));
        $rows = $stock->summary($pharmacyId);
        $lowCount = $rows->where('status', StockService::LOW)->count();

        $filter = $request->query('filter');
        if ($filter === 'low') {
            $rows = $rows->where('status', StockService::LOW);
        }

        $q = mb_strtolower(trim((string) $request->query('q')));
        if ($q !== '') {
            $rows = $rows->filter(fn ($r) => str_contains(mb_strtolower($r->medicine->name.' '.$r->medicine->generic_name), $q));
        }

        return view('stock.index', [
            'rows' => $rows->values(), 'lowCount' => $lowCount, 'filter' => $filter,
            'pharmacyId' => $pharmacyId, 'pharmacies' => $this->pharmacyList($request),
        ]);
    }

    public function edit(Request $request, Medicine $medicine): View
    {
        $pharmacyId = $this->pharmacyId($request, $request->query('pharmacy_id'));
        $level = StockLevel::where('pharmacy_id', $pharmacyId)->where('medicine_id', $medicine->medicine_id)->first();
        $current = (int) StockBatch::where('pharmacy_id', $pharmacyId)->where('medicine_id', $medicine->medicine_id)
            ->where('expiry_date', '>=', now()->toDateString())->sum('quantity');

        return view('stock.levels', [
            'medicine' => $medicine, 'level' => $level, 'current' => $current,
            'pharmacy' => Pharmacy::findOrFail($pharmacyId),
        ]);
    }

    public function update(StockLevelRequest $request, Medicine $medicine): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request, $request->input('pharmacy_id'));
        StockLevel::set($pharmacyId, (int) $medicine->medicine_id, (int) $request->validated('min_level'), (int) $request->validated('max_level'));

        return redirect()->route('stock.index', ['pharmacy_id' => $pharmacyId])->with('success', 'Stock levels saved.');
    }

    private function pharmacyId(Request $request, mixed $requested): int
    {
        $id = $request->user()->resolvePharmacyId($requested === null || $requested === '' ? null : (int) $requested);
        abort_if($id === null, 403, 'Your account has no pharmacy.');

        return $id;
    }

    private function pharmacyList(Request $request)
    {
        return $request->user()->isAdmin() ? Pharmacy::orderBy('name')->get() : collect();
    }
}
