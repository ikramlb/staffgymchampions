<?php
namespace App\Http\Controllers;

use App\Models\SupplementSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplementController extends Controller
{
    // Staff: show their sales + form
    public function index()
    {
        $sales = SupplementSale::byStaff(Auth::id())
            ->orderBy('sale_date', 'desc')
            ->paginate(15);

        $totalMonth = SupplementSale::byStaff(Auth::id())->thisMonth()->sum('total');
        $totalToday = SupplementSale::byStaff(Auth::id())->today()->sum('total');

        return view('supplements.index', compact('sales', 'totalMonth', 'totalToday'));
    }

    // Staff: store sale
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product'         => 'required|in:preworkout,creatine,whey,protein',
            'scoops'          => 'required|integer|min:1|max:500',
            'price_per_scoop' => 'required|numeric|min:0',
            'sale_date'       => 'required|date',
            'notes'           => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['total']   = $validated['scoops'] * $validated['price_per_scoop'];

        SupplementSale::create($validated);

        return back()->with('success', 'Sale recorded successfully!');
    }

    // Staff: delete sale
    public function destroy(SupplementSale $supplementSale)
    {
        if ($supplementSale->user_id !== Auth::id()) abort(403);
        $supplementSale->delete();
        return back()->with('success', 'Sale deleted.');
    }

    // Owner: see all sales
    public function ownerIndex(Request $request)
    {
        $query = SupplementSale::with('staff');

        if ($request->filled('staff_id') && $request->staff_id !== 'all') {
            $query->where('user_id', $request->staff_id);
        }
        if ($request->filled('product') && $request->product !== 'all') {
            $query->where('product', $request->product);
        }
        if ($request->filled('month')) {
            $query->whereRaw('DATE_FORMAT(sale_date, "%Y-%m") = ?', [$request->month]);
        }

        $sales      = $query->orderBy('sale_date','desc')->paginate(20)->withQueryString();
        $staffUsers = \App\Models\User::where('role','staff')->get();

        // Stats
        $stats = [
            'total_revenue' => SupplementSale::sum('total'),
            'month_revenue' => SupplementSale::thisMonth()->sum('total'),
            'total_scoops'  => SupplementSale::sum('scoops'),
            'by_product'    => SupplementSale::selectRaw('product, SUM(total) as revenue, SUM(scoops) as scoops')
                                ->groupBy('product')->get(),
            'by_staff'      => SupplementSale::selectRaw('user_id, SUM(total) as revenue')
                                ->with('staff')->groupBy('user_id')->get(),
        ];

        return view('supplements.owner', compact('sales','staffUsers','stats'));
    }
}