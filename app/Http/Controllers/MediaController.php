<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Validator;

class MediaController extends Controller
{
    // GET ALL
    public function index()
    {
        $data = Media::all();

        return response()->json([
            'status'=>'success',
            'data'=>$data
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'mahasiswa_id'=>'required',
            'kategori_id'=>'required',
            'judul'=>'required',
            'deskripsi'=>'required',
            'judul_penelitian'=>'required',
            'tahun_terbit'=>'required',
            'link_media'=>'required',
            'gambar_cover'=>'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>'error',
                'errors'=>$validator->errors()
            ],422);
        }

        $media = Media::create($request->all());

        return response()->json([
            'status'=>'success',
            'data'=>$media
        ],201);
    }

    // SHOW
    public function show($id)
    {
        $media = Media::find($id);

        if(!$media){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        return response()->json([
            'status'=>'success',
            'data'=>$media
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $media = Media::find($id);

        if(!$media){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $media->update($request->all());

        return response()->json([
            'status'=>'success',
            'data'=>$media
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $media = Media::find($id);

        if(!$media){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $media->delete();

        return response()->json([
            'status'=>'success',
            'message'=>'Data berhasil dihapus'
        ]);
    }
}