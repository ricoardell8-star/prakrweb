<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        return response()->json(Guru::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:gurus',
            'mapel' => 'required',
        ]);

        $guru = Guru::create($request->all());
        return response()->json($guru, 201);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:gurus,nip,' . $id,
            'mapel' => 'required',
        ]);

        $guru->update($request->all());
        return response()->json($guru, 200);
    }

    public function destroy($id)
    {
        $deleted = Guru::destroy($id);

        if ($deleted) {
            return response()->json(['message' => 'Guru berhasil dihapus'], 200);
        }

        return response()->json(['message' => 'Guru tidak ditemukan'], 404);
    }
}
