<?php

class SummernoteController
{
    public function upload(Request $request)
    {
        $public_path = WEB_ROOT . '/assets/files/';
        $file = $request->file('image');
        if (!$file instanceof UploadedFile) {
            echo '';
            return;
        }
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        if ($file->move($public_path, $fileName)) {
            echo asset('assets/files/' . $fileName);
        } else {
            echo '';
        }
    }

    public function delete(Request $request)
    {
        $public_path = WEB_ROOT . '/assets/files/';
        $nama_file = basename((string) $request->src);
        $filePath = $public_path . $nama_file;

        if (file_exists($filePath) && is_file($filePath)) {
            echo @unlink($filePath) ? 'berhasil di hapus' : 'gagal menghapus file';
        } else {
            echo 'file tidak ditemukan';
        }
    }

    public function delete_file(Request $request)
    {
        $public_path = WEB_ROOT . '/assets/files/';
        $fileName = basename((string) $request->src);
        $filePath = $public_path . $fileName;

        FileModel::where('nama', $fileName)->delete();
        if (file_exists($filePath) && is_file($filePath)) {
            echo @unlink($filePath) ? 'berhasil di hapus' : 'gagal menghapus file';
        } else {
            echo 'berhasil di hapus';
        }
    }

    public function unduh($file)
    {
        $safe = basename((string) $file);
        $filePath = WEB_ROOT . '/assets/files/' . $safe;
        if (file_exists($filePath)) {
            return download_response($filePath, $safe);
        }
        abort(404, 'File not found');
    }
}
