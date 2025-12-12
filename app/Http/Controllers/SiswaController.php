<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return response()->json(Siswa::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas',
            'alamat' => 'required',
        ]);

        $siswa = Siswa::create($request->all());
        return response()->json($siswa, 201);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $id,
            'alamat' => 'required',
        ]);

        $siswa->update($request->all());
        return response()->json($siswa, 200);
    }

    public function destroy($id)
    {
        $deleted = Siswa::destroy($id);

        if ($deleted) {
            return response()->json(['message' => 'Siswa berhasil dihapus'], 200);
        }

        return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
    }
}
