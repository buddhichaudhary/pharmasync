<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Purchase;
use App\Models\StockBatch;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Aim 2: record goods received. Saving a purchase also adds the quantity to stock_batches. */
class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $pharmacyId = $this->pharmacyId($request, $request->query('pharmacy_id'));

        $purchases = Purchase::with('supplier')->withCount('items')
            ->where('pharmacy_id', $pharmacyId)
            ->orderByDesc('purchase_date')->orderByDesc('purchase_id')
            ->paginate(15)->withQueryString();

        return view('purchases.index', [
            'purchases' => $purchases, 'pharmacyId' => $pharmacyId, 'pharmacies' => $this->pharmacyList($request),
        ]);
    }

    public function create(Request $request): View
    {
        $pharmacyId = $this->pharmacyId($request, $request->query('pharmacy_id'));

        return view('purchases.create', [
            'pharmacyId' => $pharmacyId, 'pharmacies' => $this->pharmacyList($request),
            'suppliers' => Supplier::orderBy('name')->get(),
            'medicines' => Medicine::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /** Autocomplete for the purchase form: active medicines whose name or generic name contains the typed letters. */
    public function medicines(Request $request): JsonResponse
    {
        $rows = Medicine::where('is_active', true)->search($request->query('q'))->orderBy('name')->limit(10)->get();

        return response()->json($rows->map(fn (Medicine $m) => [
            'id'    => $m->medicine_id,
            'label' => trim($m->name.' '.$m->strength.' ('.$m->dosage_form.')'),
        ])->values());
    }

    public function store(PurchaseRequest $request): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request, $request->input('pharmacy_id'));
        $data = $request->validated();

        // One transaction: either the whole receipt is saved with its stock, or nothing is.
        $purchase = DB::transaction(function () use ($data, $pharmacyId) {
            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'], 'pharmacy_id' => $pharmacyId, 'purchase_date' => $data['purchase_date'],
            ]);

            foreach ($data['items'] as $item) {
                $batchNo = trim($item['batch_no']);
                $purchase->items()->create([
                    'medicine_id' => $item['medicine_id'], 'batch_no' => $batchNo, 'quantity' => $item['quantity'],
                    'cost_price' => $item['cost_price'], 'expiry_date' => $item['expiry_date'],
                ]);

                // Same batch received again = add to the existing row. New batch = new row.
                $batch = StockBatch::where([
                    'pharmacy_id' => $pharmacyId, 'medicine_id' => $item['medicine_id'],
                    'batch_no' => $batchNo,
                ])->whereDate('expiry_date', $item['expiry_date'])->lockForUpdate()->first();

                if ($batch) {
                    $batch->increment('quantity', (int) $item['quantity']);
                } else {
                    StockBatch::create([
                        'pharmacy_id' => $pharmacyId, 'medicine_id' => $item['medicine_id'], 'batch_no' => $batchNo,
                        'quantity' => $item['quantity'], 'expiry_date' => $item['expiry_date'],
                    ]);
                }
            }

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase saved and stock updated.');
    }

    public function show(Request $request, Purchase $purchase): View
    {
        abort_unless($request->user()->canAccessPharmacy((int) $purchase->pharmacy_id), 403);

        return view('purchases.show', ['purchase' => $purchase->load('supplier', 'pharmacy', 'items.medicine')]);
    }

    /** BR-09: the branch comes from the logged-in user. Admin may choose. */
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
