<?php

namespace App\Http\Controllers;

use App\Models\Tender;
use App\Models\TspPurchase;
use App\Models\TspSale;
use Illuminate\Http\Request;

class TenderSalesPurchaseController extends Controller
{
    public function dashboard(Request $request)
    {
        $awardedTenders = Tender::with('department')
            ->whereIn('status', ['won', 'awarded', 'completed'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('tender_no', 'like', "%{$s}%")
                        ->orWhere('title', 'like', "%{$s}%")
                        ->orWhereHas('department', fn ($d) => $d->where('name', 'like', "%{$s}%"));
                });
            })
            ->orderByDesc('id')
            ->get();

        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $awardedTenders->first();

        $purchases = collect();
        $sales = collect();

        if ($selectedTender) {
            $purchases = TspPurchase::with(['vendor', 'items', 'payments'])
                ->where('tender_id', $selectedTender->id)
                ->when($request->filled('vendor_id'), fn ($q) => $q->where('vendor_id', $request->vendor_id))
                ->orderBy('purchase_date')
                ->get();

            $sales = TspSale::with(['items', 'receipts'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('sales_date')
                ->get();
        }

        $totalPurchase = $purchases->sum(fn ($p) => $p->total_amount);
        $totalVendorPaid = $purchases->sum(fn ($p) => $p->total_paid);
        $remainingPayable = max(0, $totalPurchase - $totalVendorPaid);

        $totalSales = $sales->sum(fn ($s) => $s->total_amount);
        $grossProfit = $totalSales - $totalPurchase;
        $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : null;

        return view('tender_sales_purchase.dashboard', compact(
            'awardedTenders',
            'selectedTender',
            'purchases',
            'sales',
            'totalPurchase',
            'totalVendorPaid',
            'remainingPayable',
            'totalSales',
            'grossProfit',
            'profitMargin'
        ));
    }
}