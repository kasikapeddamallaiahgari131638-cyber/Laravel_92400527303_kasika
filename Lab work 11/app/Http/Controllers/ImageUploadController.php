<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessImageJob;
use App\Models\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImageUploadController extends Controller
{
    public function index(): View
    {
        $uploads = ImageUpload::latest()->get();

        return view('uploads.index', compact('uploads'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
        ]);

        $file = $validated['image'];
        $path = $file->store('uploads', 'public');

        $upload = ImageUpload::create([
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'status' => 'pending',
        ]);

        ProcessImageJob::dispatch($upload);

        return redirect()
            ->route('uploads.index')
            ->with('success', 'Image uploaded. Background processing has been queued.');
    }
}
