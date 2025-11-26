<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdfdoc,docx|max:2048',
        ]);

        //simpan file ke storage/app/public/uploads
        $path = $request->file('file')->store('uploads', 'public');

        //simpan data file ke database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'File berhasil diupload dan disimpan!');
    }

    public function destroy(Upload $upload)
    {
        if ($upload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        \Storage::delete('public/' . $upload->$filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}
