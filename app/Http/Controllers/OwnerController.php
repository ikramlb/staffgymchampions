<?php
namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerController extends Controller {

    public function dashboard(Request $request) {
        Member::all()->each->refreshStatus();

        $staffUsers = User::where('role','staff')->get();
        $stats = [
            'total'         => Member::count(),
            'active'        => Member::active()->count(),
            'expiring_soon' => Member::expiringSoon()->count(),
            'expired'       => Member::expired()->count(),
        ];
        $staffStats = $staffUsers->map(fn($u) => [
            'user'          => $u,
            'total'         => $u->members()->count(),
            'active'        => $u->members()->active()->count(),
            'expiring_soon' => $u->members()->expiringSoon()->count(),
            'expired'       => $u->members()->expired()->count(),
        ]);

        $query = Member::with('creator');
        if ($request->filled('status') && $request->status !== 'all')
            $query->where('status', $request->status);
        if ($request->filled('staff_id') && $request->staff_id !== 'all')
            $query->where('created_by', $request->staff_id);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q
                ->where('first_name','like',"%$s%")
                ->orWhere('last_name','like',"%$s%")
                ->orWhere('cin','like',"%$s%")
                ->orWhere('phone','like',"%$s%")
            );
        }
        $members = $query->latest()->paginate(20)->withQueryString();
        return view('dashboard.owner', compact('stats','staffStats','staffUsers','members'));
    }
}