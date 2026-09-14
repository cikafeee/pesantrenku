<?php

namespace App\Http\Controllers;

use App\Models\Halaqah;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HalaqahController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Mengambil Role Pengguna
    |--------------------------------------------------------------------------
    */
    private function rolePengguna(): string
    {
        return strtolower(
            Auth::user()->role ?? ''
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Akses Pengelolaan Data Halaqah
    |--------------------------------------------------------------------------
    |
    | Bagian Pengasuhan dan Waka Tahfizh dapat:
    | - melihat data;
    | - menambahkan data;
    | - mengubah data.
    |
    */
    private function pastikanBisaKelolaHalaqah(): void
    {
        $role = $this->rolePengguna();

        if (
            !in_array(
                $role,
                [
                    'pengasuhan',
                    'waka_tahfizh',
                ],
                true
            )
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk mengelola data Halaqah.'
            );
        }
    }

    public function index()
    {
        $this->pastikanBisaKelolaHalaqah();

        $halaqah = Halaqah::with('kelas')
            ->get();

        $kelas = Kelas::all();

        /*
         * Variabel ini digunakan pada Blade untuk
         * mengatur tampilan tombol berdasarkan role.
         */
        $role = $this->rolePengguna();

        $bisaKelolaHalaqah = in_array(
            $role,
            [
                'pengasuhan',
                'waka_tahfizh',
            ],
            true
        );

        $bisaHapusHalaqah = in_array(
            $role,
            [
                'pengasuhan',
                'waka_tahfizh',
            ],
            true
        );

        return view(
            'halaqah.index',
            compact(
                'halaqah',
                'kelas',
                'role',
                'bisaKelolaHalaqah',
                'bisaHapusHalaqah'
            )
        );
    }

    public function create()
    {
        $this->pastikanBisaKelolaHalaqah();

        return view('halaqah.create');
    }

    public function store(Request $request)
    {
        $this->pastikanBisaKelolaHalaqah();

        $request->validate([
            'kelas_id' =>
            'required|exists:kelas,id_kelas',

            'nama_halaqah' =>
            'required',

            'grade_halaqah' =>
            'nullable',
        ]);

        $duplikatHalaqah = Halaqah::query()
            ->where(
                'kelas_id',
                $request->kelas_id
            )
            ->where(
                function ($query) use ($request) {
                    $query
                        ->where(
                            'nama_halaqah',
                            $request->nama_halaqah
                        )
                        ->orWhere(
                            'grade_halaqah',
                            $request->grade_halaqah
                        );
                }
            )
            ->exists();

        if ($duplikatHalaqah) {
            return back()
                ->withErrors([
                    'nama_halaqah' =>
                    'Nama Halaqah atau Grade tersebut sudah digunakan pada kelas ini.',
                ])
                ->withInput();
        }

        Halaqah::create([
            'kelas_id' =>
            $request->kelas_id,

            'nama_halaqah' =>
            $request->nama_halaqah,

            'grade_halaqah' =>
            $request->grade_halaqah,
        ]);

        return redirect()
            ->route('halaqah.index')
            ->with(
                'success',
                'Data Halaqah berhasil ditambahkan.'
            );
    }

    public function edit($id)
    {
        $this->pastikanBisaKelolaHalaqah();

        $halaqah = Halaqah::findOrFail($id);

        return view(
            'halaqah.edit',
            compact('halaqah')
        );
    }

    public function update(
        Request $request,
        $id
    ) {
        $this->pastikanBisaKelolaHalaqah();

        $request->validate([
            'kelas_id' =>
            'required|exists:kelas,id_kelas',

            'nama_halaqah' =>
            'required',

            'grade_halaqah' =>
            'nullable',
        ]);

        $duplikatHalaqah = Halaqah::query()
            ->where(
                'kelas_id',
                $request->kelas_id
            )
            ->where(
                'id_halaqah',
                '!=',
                $id
            )
            ->where(
                function ($query) use ($request) {
                    $query
                        ->where(
                            'nama_halaqah',
                            $request->nama_halaqah
                        )
                        ->orWhere(
                            'grade_halaqah',
                            $request->grade_halaqah
                        );
                }
            )
            ->exists();

        if ($duplikatHalaqah) {
            return back()
                ->withErrors([
                    'nama_halaqah' =>
                    'Nama Halaqah atau Grade tersebut sudah digunakan pada kelas ini.',
                ])
                ->withInput();
        }

        $halaqah =
            Halaqah::findOrFail($id);

        $halaqah->update([
            'kelas_id' =>
            $request->kelas_id,

            'nama_halaqah' =>
            $request->nama_halaqah,

            'grade_halaqah' =>
            $request->grade_halaqah,
        ]);

        return redirect()
            ->route('halaqah.index')
            ->with(
                'success',
                'Data Halaqah berhasil diperbarui.'
            );
    }

    public function destroy($id)
    {
        $this->pastikanBisaKelolaHalaqah();

        $halaqah = Halaqah::findOrFail($id);

        $halaqah->delete();

        return redirect()
            ->route('halaqah.index')
            ->with(
                'success',
                'Data Halaqah berhasil dihapus.'
            );
    }
}
