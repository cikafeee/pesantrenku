<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\JenisPrestasi;

class JenisPrestasiController extends Controller
{
    private function pastikanPengasuhan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mengelola jenis prestasi.');
        }
    }

    public function index(Request $request)
    {
        $this->pastikanPengasuhan();

        $keyword = $request->keyword;

        $jenisPrestasi = JenisPrestasi::when($keyword, function ($query, $keyword) {
            $query->where('nama_prestasi', 'like', "%{$keyword}%")
                ->orWhere('tingkat', 'like', "%{$keyword}%");
        })
            ->orderBy('poin', 'desc')
            ->get();

        return view('jenis-prestasi.index', compact('jenisPrestasi', 'keyword'));
    }

    public function store(Request $request)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'nama_prestasi' => 'required|string|max:100|unique:jenis_prestasi,nama_prestasi',
            'tingkat' => 'nullable',
            'poin' => 'required|integer|min:0|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama_prestasi.unique' => 'Jenis prestasi ini sudah terdaftar.',
        ]);

        JenisPrestasi::create($request->all());

        return redirect()->route('jenis-prestasi.index')
            ->with('success', 'Jenis prestasi berhasil ditambahkan.');
    }

    public function update(Request $request, JenisPrestasi $jenisPrestasi)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'nama_prestasi' => 'required|string|max:100|unique:jenis_prestasi,nama_prestasi,' . $jenisPrestasi->id_jenis_prestasi . ',id_jenis_prestasi',
            'tingkat' => 'nullable',
            'poin' => 'required|integer|min:0|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama_prestasi.unique' => 'Jenis prestasi ini sudah terdaftar.',
        ]);

        $jenisPrestasi->update($request->all());

        return redirect()->route('jenis-prestasi.index')
            ->with('success', 'Jenis prestasi berhasil diperbarui.');
    }

    public function destroy(JenisPrestasi $jenisPrestasi)
    {
        $this->pastikanPengasuhan();

        $jenisPrestasi->delete();

        return redirect()->route('jenis-prestasi.index')
            ->with('success', 'Jenis prestasi berhasil dihapus.');
    }
}
