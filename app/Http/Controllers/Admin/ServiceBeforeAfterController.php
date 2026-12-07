<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceBeforeAfter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ServiceBeforeAfterController extends Controller
{
    public function store(Request $request, Service $service)
    {
        $request->validate([
            'title'        => 'nullable|string|max:255',
            'before_image' => 'required|image|max:5120',
            'after_image'  => 'required|image|max:5120',
        ]);

        // Same folder as the service banner and gallery: public/images/{service-slug}/
        $folder = Str::slug($service->title);

        $service->beforeAfters()->create([
            'title'        => $request->input('title'),
            'before_image' => Userhelper::imageuploadHelper($request->file('before_image'), $folder),
            'after_image'  => Userhelper::imageuploadHelper($request->file('after_image'), $folder),
            'sort_order'   => ($service->beforeAfters()->max('sort_order') ?? -1) + 1,
        ]);

        return back()->with('success', 'Project added successfully.');
    }

    public function destroy(ServiceBeforeAfter $beforeAfter)
    {
        $folder = Str::slug($beforeAfter->service->title);

        foreach ([$beforeAfter->before_image, $beforeAfter->after_image] as $file) {
            $path = public_path("images/{$folder}/{$file}");

            if ($file && File::exists($path)) {
                File::delete($path);
            }
        }

        $beforeAfter->delete();

        return back()->with('success', 'Project deleted successfully.');
    }
}
