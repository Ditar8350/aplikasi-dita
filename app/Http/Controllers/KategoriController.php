<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    // GET ALL
    public function index()
    {
        $data = Kategori::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama_kategori' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>'error',
                'errors'=>$validator->errors()
            ],422);
        }

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$kategori
        ],201);
    }

    // SHOW DETAIL
    public function show($id)
    {
        $kategori = Kategori::find($id);

        if(!$kategori){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        return response()->json([
            'status'=>'success',
            'data'=>$kategori
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if(!$kategori){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $validator = Validator::make($request->all(),[
            'nama_kategori'=>'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>'error',
                'errors'=>$validator->errors()
            ],422);
        }

        $kategori->update([
            'nama_kategori'=>$request->nama_kategori
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$kategori
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if(!$kategori){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $kategori->delete();

        return response()->json([
            'status'=>'success',
            'message'=>'Data berhasil dihapus'
        ]);
    }
}