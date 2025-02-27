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
        $public_path = realpath(base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id/');
        $file = $request->file('image');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $filePath = $public_path . '/assets/files/' . $fileName;
        
        if ($file->move($public_path . '/assets/files/', $fileName)) {
            $nama_file = $fileName;
        } else {
            $nama_file = "";
        }
        
        // $nama_file = Str::replace('assets/files/', '', $request->file('image')->store('assets/files'));
        echo asset('assets/files/' . $nama_file);
    }

    public function delete(Request $request)
    {
        $public_path = realpath(base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id/');
        $array = explode('/', $request->src);
        $nama_file = $array[count($array) - 1];
        $filePath = $public_path . '/assets/files/' . $nama_file;
        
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
        $public_path = realpath(base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id/');
        $fileName = basename($request->src);
        $filePath = $public_path . '/assets/files/' . $fileName;
        
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                FileModel::where('nama', $fileName)->delete();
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
        // $filePath = Storage::path('assets/files/' . $file);
        // $filePath = public_path('assets/files/' . $file);
        // $filePath = 'assets/files/' . $file;
        
        // $filePath = public_path('assets/files/' . $file);
        $public_path = realpath(base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id/');
        $filePath = $public_path .'/assets/files/' . $file; 
        // dd($filePath);

        if (file_exists($filePath)) {
            header('Content-Type: ' . mime_content_type($filePath));
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } else {
            abort(404, 'File not found');
        }

        // return Storage::download('assets/files/' . $file);
    }
}
