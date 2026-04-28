<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi; 
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{

    public function index()
    {
        $prodi = Prodi::all(); 
        return response()->json($prodi, 200);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Simpan data
        $prodi = Prodi::create($request->all());

        if ($prodi) {
            return response()->json([
                'status' => 'success',
                'data'   => $prodi 
            ], 201);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Gagal menyimpan data',
        ], 500);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $prodi->update($request->all());

        return response()->json([
            'status' => 'success',
            'data'   => $prodi
        ], 200);
    }
    public function destroy(string $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}