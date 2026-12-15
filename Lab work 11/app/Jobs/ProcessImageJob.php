<?php

namespace App\Jobs;

use App\Models\ImageUpload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public ImageUpload $upload)
    {
    }

    public function handle(): void
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($this->upload->path)) {
            throw new \RuntimeException('Uploaded image file was not found.');
        }

        $absolutePath = $disk->path($this->upload->path);
        $imageInfo = @getimagesize($absolutePath);

        if ($imageInfo === false) {
            throw new \RuntimeException('The uploaded file could not be read as an image.');
        }

        $this->upload->update([
            'status' => 'completed',
            'mime_type' => $imageInfo['mime'] ?? null,
            'file_size' => $disk->size($this->upload->path),
            'width' => $imageInfo[0] ?? null,
            'height' => $imageInfo[1] ?? null,
            'error_message' => null,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $this->upload->update([
            'status' => 'failed',
            'error_message' => $exception?->getMessage() ?? 'Image processing failed.',
        ]);
    }
}
