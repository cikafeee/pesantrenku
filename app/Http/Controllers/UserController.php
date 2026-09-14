<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $userLogin = Auth::user();

        if (!$userLogin || $userLogin->role !== 'pengasuhan') {
            abort(403, 'Anda tidak memiliki akses ke master data user.');
        }

        $keyword = $request->keyword;
        $role = $request->role;
        $status = $request->status;

        $users = User::with(['musyrif.asrama', 'muhafizh.kelas'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('users.index', compact(
            'users',
            'keyword',
            'role',
            'status'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $userLogin = Auth::user();

        if (!$userLogin || $userLogin->role !== 'pengasuhan') {
            abort(403, 'Anda tidak memiliki akses untuk mengubah status user.');
        }

        $request->validate([
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === $userLogin->id && $request->status === 'Tidak Aktif') {
            return back()->with('error', 'Akun yang sedang digunakan tidak boleh dinonaktifkan.');
        }

        $user->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Status user berhasil diperbarui.');
    }
}
