<?php

namespace App\Http\Controllers;

use App\Models\FileUpload;
use App\Jobs\ProcessCsvFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    // Show list of uploads
    public function index()
    {
        $uploads = FileUpload::latest()->get();
        return view('uploads.index', compact('uploads'));
    }
    public function status()
    {
        $uploads = \App\Models\FileUpload::latest()->get(['id', 'status']);
        return response()->json($uploads);
    }

    // Handle CSV upload
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $filename = $file->getClientOriginalName();
        $path = $file->store('uploads', 'local'); // storage/app/uploads

        // Create FileUpload record
        $upload = FileUpload::create([
            'filename' => $filename,
            'filepath' => $path,
            'status' => 'pending',
        ]);

        // Dispatch background job
        ProcessCsvFile::dispatch($upload);

        return redirect()->back()->with('success', 'File uploaded! Processing in background.');
    }
}
