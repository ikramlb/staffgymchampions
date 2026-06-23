<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    // ── List all staff ────────────────────────────────────
    public function index()
    {
        $staffList = User::where('role', 'staff')
            ->withCount('members')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.index', compact('staffList'));
    }

    // ── Show create form ──────────────────────────────────
    public function create()
    {
        return view('staff.create');
    }

    // ── Store new staff ───────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:100',
            'username'              => 'required|string|max:50|unique:users,username|alpha_dash',
            'email'                 => 'required|email|unique:users,email',
            'password'              => ['required', 'confirmed', Password::min(6)],
        ]);

        $staff = User::create([
            'name'     => $validated['name'],
            'username' => strtolower($validated['username']),
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'staff',
        ]);

        // Pass credentials to view via session so owner can share them
        session([
            'new_staff_credentials' => [
                'name'     => $staff->name,
                'username' => $staff->username,
                'password' => $validated['password'], // plain text once, then gone
            ]
        ]);

        return redirect()->route('owner.staff.index')
            ->with('show_credentials', true);
    }

    // ── Toggle active/inactive ────────────────────────────
    public function toggleStatus(User $user)
    {
        if ($user->isOwner()) abort(403);

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "{$user->name} has been {$status}.");
    }

    // ── Delete staff ──────────────────────────────────────
    public function destroy(User $user)
    {
        if ($user->isOwner()) abort(403);
        $user->delete();
        return back()->with('success', "{$user->name} has been removed.");
    }
}