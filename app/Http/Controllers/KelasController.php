<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    private function pastikanPengasuhan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mengelola data kelas.');
        }
    }

    public function index()
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::all();

        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $this->pastikanPengasuhan();

        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah terdaftar.',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('kelas.index');
    }

    public function edit($id)
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::findOrFail($id);

        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, $id)
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $id . ',id_kelas',
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah terdaftar.',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('kelas.index');
    }

    public function destroy($id)
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::findOrFail($id);

        $kelas->delete();

        return redirect()->route('kelas.index');
    }
}
