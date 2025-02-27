<?php

namespace App\Http\Controllers;

use App\Models\FileModel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SummernoteController extends Controller
{
    public function upload(Request $request)
    {
        $public_path = public_path('assets/files/'); // Mendapatkan path ke direktori public/assets/files
        $file = $request->file('image');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension(); // Generate unique filename
        $filePath = $public_path . $fileName;
        
        if ($file->move($public_path, $fileName)) { // Menggunakan move()
            $nama_file = $fileName;
            echo asset('assets/files/' . $nama_file);
        } else {
            echo "";
        }
        
        // $nama_file = Str::replace('assets/files/', '', $request->file('image')->store('assets/files'));
        // echo asset('assets/files/' . $nama_file);
    }

    public function delete(Request $request)
    {
        $public_path = public_path('assets/files/');
        $nama_file = basename($request->src);
        $filePath = $public_path . $nama_file;
        
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                echo "berhasil di hapus";
            } else {
                echo "gagal menghapus file";
            }
        } else {
            echo "file tidak ditemukan";
        }
        
        // $array = explode('/', $request->src);
        // $nama_file = $array[count($array) - 1];

        // Storage::delete('assets/files/' . $nama_file);
        // echo "berhasil di hapus";
    }

    public function delete_file(Request $request)
    {
        $public_path = public_path('assets/files/');
        $fileName = basename($request->src);
        $filePath = $public_path . $fileName;
        
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                FileModel::where('nama', $fileName)->delete(); // Menghapus record dari database
                echo "berhasil di hapus";
            } else {
                echo "gagal menghapus file";
            }
        } else {
            echo "file tidak ditemukan";
        }

        // FileModel::where('nama', $request->src)
        //     ->delete();
        // Storage::delete('assets/files/' . $request->src);
    }

    public function unduh($file)
    {
        $filePath = public_path('assets/files/' . $file);
        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            abort(404, 'File not found');
        }

        // return Storage::download('assets/files/' . $file);
    }
}
