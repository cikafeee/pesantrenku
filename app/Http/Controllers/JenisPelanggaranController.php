<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\JenisPelanggaran;

class JenisPelanggaranController extends Controller
{
    private function pastikanPengasuhan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mengelola jenis pelanggaran.');
        }
    }

    public function index(Request $request)
    {
        $this->pastikanPengasuhan();

        $keyword = $request->keyword;

        $jenisPelanggaran = JenisPelanggaran::when($keyword, function ($query, $keyword) {
            $query->where('nama_pelanggaran', 'like', "%{$keyword}%")
                ->orWhere('nama_kategori', 'like', "%{$keyword}%")
                ->orWhere('kode_kategori', 'like', "%{$keyword}%");
        })
            ->orderBy('kode_kategori', 'asc')
            ->orderBy('poin', 'asc')
            ->get();

        return view('jenis-pelanggaran.index', compact('jenisPelanggaran', 'keyword'));
    }

    public function store(Request $request)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'kode_kategori' => 'required|max:5',
            'nama_kategori' => 'required',
            'nama_pelanggaran' => 'required|string|max:100|unique:jenis_pelanggaran,nama_pelanggaran',
            'poin' => 'required|integer|min:0|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
            'keterangan' => 'nullable',
        ], [
            'nama_pelanggaran.unique' => 'Jenis pelanggaran ini sudah terdaftar.',
        ]);

        JenisPelanggaran::create($request->all());

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function update(Request $request, JenisPelanggaran $jenisPelanggaran)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'kode_kategori' => 'required|max:5',
            'nama_kategori' => 'required',
            'nama_pelanggaran' => 'required|string|max:100|unique:jenis_pelanggaran,nama_pelanggaran,' . $jenisPelanggaran->id_jenis_pelanggaran . ',id_jenis_pelanggaran',
            'poin' => 'required|integer|min:0|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
            'keterangan' => 'nullable',
        ], [
            'nama_pelanggaran.unique' => 'Jenis pelanggaran ini sudah terdaftar.',
        ]);

        $jenisPelanggaran->update($request->all());

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(JenisPelanggaran $jenisPelanggaran)
    {
        $this->pastikanPengasuhan();

        $jenisPelanggaran->delete();

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }
}
