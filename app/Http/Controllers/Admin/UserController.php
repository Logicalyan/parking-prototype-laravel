<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\OperatorGate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index()
    {
        // simple-datatables handles client-side search/sort/pagination
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $gates = Gate::active()->get();
        return view('admin.users.create', compact('gates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,operator,member',
            'phone'    => 'nullable|string|max:20',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);

        return $this->successRedirect('admin.users.index', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $gates         = Gate::active()->get();
        $assignedGates = OperatorGate::where('user_id', $user->id)
            ->where('assigned_date', today())
            ->where('is_active', true)
            ->pluck('gate_id')
            ->toArray();

        return view('admin.users.edit', compact('user', 'gates', 'assignedGates'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:8|confirmed',
            'role'      => 'required|in:admin,operator,member',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return $this->successRedirect('admin.users.index', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return $this->backWithError('Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return $this->backWithSuccess('Pengguna berhasil dihapus.');
    }

    public function assignGate(Request $request, User $user)
    {
        $data = $request->validate([
            'gate_id'       => 'required|exists:gates,id',
            'assigned_date' => 'required|date',
            'shift_start'   => 'nullable|date_format:H:i',
            'shift_end'     => 'nullable|date_format:H:i',
        ]);

        OperatorGate::updateOrCreate(
            ['user_id' => $user->id, 'gate_id' => $data['gate_id'], 'assigned_date' => $data['assigned_date']],
            array_merge($data, ['is_active' => true])
        );

        return $this->backWithSuccess('Operator berhasil ditempatkan di gate.');
    }
}
