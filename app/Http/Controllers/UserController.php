<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $query = User::with('club');

        // Access Control
        if ($currentUser->role === 'admin_pengcab') {
            // Admin Pengcab sees everyone? Or just specific? 
            // Usually superadmin manages users. 
        } elseif ($currentUser->role !== 'superadmin') {
            abort(403, 'Unauthorized access.');
        }

        // Filters
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeSuperAdmin();
        $clubs = Club::where('status', 'aktif')->get();
        return view('user.form', compact('clubs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin_pengcab,admin_club',
            'id_club' => 'required_if:role,admin_club|nullable|exists:clubs,id',
            'is_active' => 'boolean',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'id_club' => $validated['id_club'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorizeSuperAdmin();
        $clubs = Club::where('status', 'aktif')->get();
        return view('user.form', compact('user', 'clubs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin_pengcab,admin_club',
            'id_club' => 'required_if:role,admin_club|nullable|exists:clubs,id',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'id_club' => $validated['id_club'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('user.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Nonaktifkan user (bukan delete).
     */
    public function destroy(User $user)
    {
        $this->authorizeSuperAdmin();

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => 0]);

        return redirect()->route('user.index')->with('success', 'Pengguna telah dinonaktifkan.');
    }

    /**
     * Toggle status aktif/nonaktif.
     */
    public function toggleActive($id)
    {
        $this->authorizeSuperAdmin();
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat mengubah status akun sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'Status pengguna berhasil diubah.');
    }

    private function authorizeSuperAdmin()
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Hanya SuperAdmin yang memiliki akses fitur ini.');
        }
    }
}
