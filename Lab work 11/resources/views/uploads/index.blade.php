<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Async Image Upload</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 16px; color: #222; }
        .panel { border: 1px solid #ddd; border-radius: 10px; padding: 20px; margin-bottom: 24px; }
        .success { background: #e8f7ec; padding: 12px; border-radius: 6px; }
        .error { color: #b00020; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; border-bottom: 1px solid #eee; padding: 10px 8px; vertical-align: top; }
        img { max-width: 100px; max-height: 80px; object-fit: cover; }
        .status { font-weight: bold; text-transform: capitalize; }
    </style>
</head>
<body>
    <h1>Asynchronous Image Upload</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <div class="panel">
        <h2>Upload an image</h2>
        <form method="POST" action="{{ route('uploads.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Upload image</button>
        </form>
        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror
        <p>Allowed: JPG, JPEG, PNG, WEBP, GIF. Maximum size: 10 MB.</p>
    </div>

    <div class="panel">
        <h2>Uploaded images</h2>
        @if ($uploads->isEmpty())
            <p>No images uploaded yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Image details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uploads as $upload)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $upload->path) }}" alt="{{ $upload->original_name }}">
                            </td>
                            <td>{{ $upload->original_name }}</td>
                            <td class="status">{{ $upload->status }}</td>
                            <td>
                                @if ($upload->status === 'completed')
                                    {{ $upload->width }} × {{ $upload->height }} px<br>
                                    {{ $upload->mime_type }}<br>
                                    {{ number_format(($upload->file_size ?? 0) / 1024, 1) }} KB
                                @elseif ($upload->status === 'failed')
                                    <span class="error">{{ $upload->error_message }}</span>
                                @else
                                    Waiting for queue worker...
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
