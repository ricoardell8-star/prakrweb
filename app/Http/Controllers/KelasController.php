<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return response()->json(Kelas::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'wali_kelas' => 'required',
            'jumlah_siswa' => 'required|numeric',
        ]);

        $kelas = Kelas::create($request->all());
        return response()->json($kelas, 201);
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required',
            'wali_kelas' => 'required',
            'jumlah_siswa' => 'required|numeric',
        ]);

        $kelas->update($request->all());
        return response()->json($kelas, 200);
    }

    public function destroy($id)
    {
        $deleted = Kelas::destroy($id);

        if ($deleted) {
            return response()->json(['message' => 'Kelas berhasil dihapus'], 200);
        }

        return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
    }
}
