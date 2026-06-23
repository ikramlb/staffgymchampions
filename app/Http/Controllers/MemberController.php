<?php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class MemberController extends Controller {

    public function index(Request $request) {
        Member::byStaff(Auth::id())->get()->each->refreshStatus();
        $query = Member::byStaff(Auth::id())->with('creator');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q
                ->where('first_name','like',"%$s%")
                ->orWhere('last_name','like',"%$s%")
                ->orWhere('cin','like',"%$s%")
                ->orWhere('phone','like',"%$s%")
            );
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        $members = $query->latest()->paginate(15)->withQueryString();
        return view('members.index', compact('members'));
    }

    public function create() {
        return view('members.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'cin'               => 'required|string|max:20|unique:members,cin',
            'phone'             => 'required|string|max:20',
            'address'           => 'nullable|string|max:255',
            'subscription_type' => 'required|in:1,3,6,12',
            'start_date'        => 'required|date',
            'price'             => 'required|numeric|min:0',
        ]);
        $data['created_by'] = Auth::id();
        Member::create($data);
        return redirect()->route('staff.members.index')->with('success','Membre ajouter avec succes!');
    }

    public function edit(Member $member) {
        $this->authorizeStaff($member);
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member) {
        $this->authorizeStaff($member);
        $data = $request->validate([
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'cin'               => 'required|string|max:20|unique:members,cin,'.$member->id,
            'phone'             => 'required|string|max:20',
            'address'           => 'nullable|string|max:255',
            'subscription_type' => 'required|in:1,3,6,12',
            'start_date'        => 'required|date',
            'price'             => 'required|numeric|min:0',
        ]);
        $member->update($data);
        return redirect()->route('staff.members.index')->with('success','Membre modifier avec succes!');
    }

    public function destroy(Member $member) {
        $this->authorizeStaff($member);
        $member->delete();
        return redirect()->route('staff.members.index')->with('success','Membre supprimer!');
    }

    private function authorizeStaff(Member $member): void {
        if ($member->created_by !== Auth::id()) abort(403);
    }
    public function invoice(Member $member)
{
    // Only staff who created this member
    $this->authorizeStaff($member);

    $pdf = Pdf::loadView('members.invoice', [
        'member' => $member,
        'staff'  => auth()->user(),
    ])->setPaper('a4', 'portrait');

    return $pdf->stream("invoice-{$member->cin}.pdf");
 }
}

