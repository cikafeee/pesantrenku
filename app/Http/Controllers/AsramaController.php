<?php

namespace App\Http\Controllers;

use App\Models\Asrama;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsramaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Akses Pengelolaan Data Asrama
    |--------------------------------------------------------------------------
    |
    | Bagian Pengasuhan dan Ketua Rayon dapat melihat,
    | menambah, mengubah, serta menghapus data Asrama.
    |
    */
    private function pastikanPengelolaAsrama(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if (
            !in_array(
                $role,
                [
                    'pengasuhan',
                    'ketua_rayon',
                ],
                true
            )
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk mengelola data Asrama.'
            );
        }
    }

    public function index(Request $request)
    {
        $this->pastikanPengelolaAsrama();

        $keyword = $request->keyword;

        $asrama = Asrama::with([
            'kelas',
            'musyrif' => function ($query) {
                $query
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->orderBy(
                        'nama_musyrif',
                        'asc'
                    );
            },
        ])
            ->when(
                $keyword,
                function ($query, $keyword) {
                    $query->where(
                        function ($subQuery) use ($keyword) {
                            $subQuery
                                ->where(
                                    'nama_asrama',
                                    'like',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'keterangan',
                                    'like',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'status',
                                    'like',
                                    "%{$keyword}%"
                                )
                                ->orWhereHas(
                                    'kelas',
                                    function ($kelasQuery) use ($keyword) {
                                        $kelasQuery->where(
                                            'nama_kelas',
                                            'like',
                                            "%{$keyword}%"
                                        );
                                    }
                                );
                        }
                    );
                }
            )
            ->orderByRaw(
                'CASE WHEN kelas_id IS NULL THEN 1 ELSE 0 END'
            )
            ->orderBy(
                'kelas_id',
                'asc'
            )
            ->orderBy(
                'nama_asrama',
                'asc'
            )
            ->get();

        $kelas = Kelas::urutNatural()->get();

        return view(
            'asrama.index',
            compact(
                'asrama',
                'kelas',
                'keyword'
            )
        );
    }

    public function store(Request $request)
    {
        $this->pastikanPengelolaAsrama();

        $request->validate(
            [
                'kelas_id' => [
                    'required',
                    'exists:kelas,id_kelas',
                ],

                'nama_asrama' => [
                    'required',
                    'max:100',
                    'unique:asrama,nama_asrama',
                ],

                'keterangan' => [
                    'nullable',
                ],

                'status' => [
                    'required',
                    'in:Aktif,Tidak Aktif',
                ],
            ],
            [
                'kelas_id.required' =>
                'Kelas wajib dipilih.',

                'kelas_id.exists' =>
                'Data kelas tidak ditemukan.',

                'nama_asrama.required' =>
                'Nama Asrama wajib diisi.',

                'nama_asrama.unique' =>
                'Asrama ini sudah tersedia. Masukkan Asrama lain.',

                'status.required' =>
                'Status Asrama wajib dipilih.',

                'status.in' =>
                'Status Asrama tidak valid.',
            ]
        );

        Asrama::create([
            'kelas_id' =>
            $request->kelas_id,

            'nama_asrama' =>
            $request->nama_asrama,

            'keterangan' =>
            $request->keterangan,

            'status' =>
            $request->status,
        ]);

        return redirect()
            ->route('asrama.index')
            ->with(
                'success',
                'Data Asrama berhasil ditambahkan.'
            );
    }

    public function update(
        Request $request,
        $id
    ) {
        $this->pastikanPengelolaAsrama();

        $asrama = Asrama::findOrFail($id);

        $request->validate(
            [
                'kelas_id' => [
                    'required',
                    'exists:kelas,id_kelas',
                ],

                'nama_asrama' => [
                    'required',
                    'max:100',
                    'unique:asrama,nama_asrama,'
                        . $id
                        . ',id_asrama',
                ],

                'keterangan' => [
                    'nullable',
                ],

                'status' => [
                    'required',
                    'in:Aktif,Tidak Aktif',
                ],
            ],
            [
                'kelas_id.required' =>
                'Kelas wajib dipilih.',

                'kelas_id.exists' =>
                'Data kelas tidak ditemukan.',

                'nama_asrama.required' =>
                'Nama Asrama wajib diisi.',

                'nama_asrama.unique' =>
                'Asrama ini sudah tersedia. Gunakan Asrama lain.',

                'status.required' =>
                'Status Asrama wajib dipilih.',

                'status.in' =>
                'Status Asrama tidak valid.',
            ]
        );

        $asrama->update([
            'kelas_id' =>
            $request->kelas_id,

            'nama_asrama' =>
            $request->nama_asrama,

            'keterangan' =>
            $request->keterangan,

            'status' =>
            $request->status,
        ]);

        return redirect()
            ->route('asrama.index')
            ->with(
                'success',
                'Data Asrama berhasil diperbarui.'
            );
    }

    public function destroy($id)
    {
        $this->pastikanPengelolaAsrama();

        $asrama = Asrama::findOrFail($id);

        $asrama->delete();

        return redirect()
            ->route('asrama.index')
            ->with(
                'success',
                'Data Asrama berhasil dihapus.'
            );
    }
}
