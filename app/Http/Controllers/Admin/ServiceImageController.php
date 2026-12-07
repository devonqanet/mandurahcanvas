<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ServiceImageController extends Controller
{
    public function destroy(ServiceImage $image)
    {
        $path = public_path('images/' . Str::slug($image->service->title) . '/' . $image->image);

        if ($image->image && File::exists($path)) {
            File::delete($path);
        }

        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }
}
