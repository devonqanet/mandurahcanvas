<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GalleryImageController extends Controller
{
    public function index(Request $request)
    {
        $images = GalleryImage::with('category')
            ->when($request->category_id, function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('sort_order', 'asc')
            ->paginate(24);

        $categories = GalleryCategory::orderBy('name')->get();

        return view(
            'admin.gallery.images.index',
            compact('images', 'categories')
        );
    }

    public function create()
    {
        $categories = GalleryCategory::where('status', 1)->get();

        return view(
            'admin.gallery.images.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:gallery_categories,id',
            'images' => 'required|array|min:1|max:50',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $categoryname = GalleryCategory::where('id', $request->category_id)->where('status', 1)->value('name');
        
        $lastOrder = GalleryImage::where('category_id', $request->category_id)->max('sort_order') ?? 0;
    
        foreach ($request->file('images') as $image) {

            // $path = $image->store('gallery', 'public');

            $galleryimagename = Userhelper::imageuploadHelper($image, $categoryname.' '.'gallery');
        
            GalleryImage::create([
                'category_id' => $request->category_id,
                'image' => $galleryimagename,
                'alt_text' => pathinfo(
                    $image->getClientOriginalName(),
                    PATHINFO_FILENAME
                ),
                'sort_order' => ++$lastOrder,
                'status' => 1
            ]);
        }

        return redirect()
            ->route('gallery-images.index')
            ->with('success', 'Images uploaded successfully.');
    }

    public function edit(GalleryImage $gallery_image)
    {
        $categories = GalleryCategory::all();

        return view(
            'admin.gallery.images.edit',
            compact('gallery_image', 'categories')
        );
    }

   public function update(Request $request, GalleryImage $gallery_image)
    {
        $request->validate([
            'category_id' => 'required|exists:gallery_categories,id',
            'alt_text' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|boolean'
        ]);

        $oldCategoryName = $gallery_image->category->name;

        $newCategory = GalleryCategory::findOrFail($request->category_id);

        $newCategoryName = $newCategory->name;

        $data = [
            'category_id' => $request->category_id,
            'alt_text' => $request->alt_text,
            'status' => $request->status
        ];

        $oldPath = public_path(
            'images/'.$oldCategoryName.' gallery/'.$gallery_image->image
        );

        // If new image is uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload new image
            $galleryimagename = Userhelper::imageuploadHelper(
                $request->file('image'),
                $newCategoryName.' gallery'
            );

            $data['image'] = $galleryimagename;
        }

        // If category changes but no new image is uploaded
        elseif ($oldCategoryName != $newCategoryName) {

            $newFolder = public_path('images/'.$newCategoryName.' gallery');

            if (!File::exists($newFolder)) {
                File::makeDirectory($newFolder, 0755, true);
            }

            if (File::exists($oldPath)) {

                File::move(
                    $oldPath,
                    $newFolder.'/'.$gallery_image->image
                );
            }
        }

        $gallery_image->update($data);

        return redirect()
            ->route('gallery-images.index')
            ->with('success', 'Image updated successfully.');
    }

    public function destroy(GalleryImage $gallery_image)
    {
        // Get image path
        $categoryName = $gallery_image->category?->name;

        if ($categoryName && $gallery_image->image) {

            $oldPath = public_path(
                'images/'.$categoryName.' gallery/'.$gallery_image->image
            );

            // Delete physical image
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        // Delete database record
        $gallery_image->delete();

        return redirect()
            ->route('gallery-images.index')
            ->with('success', 'Image deleted successfully!');
    }

    public function toggleStatus(GalleryImage $gallery_image)
    {
        $gallery_image->update([
            'status' => !$gallery_image->status
        ]);

        return back()->with('success', 'Image status updated!');
    }

    public function sort(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:gallery_images,id'
        ]);

        DB::transaction(function () use ($request) {

            foreach ($request->ids as $index => $id) {

                GalleryImage::where('id', $id)->update([
                    'sort_order' => $index + 1
                ]);

            }

        });

        return response()->json([
            'success' => true,
            'message' => 'Image order updated successfully!'
        ]);
    }

    public function uploadMultiple(Request $request)
    {
        return $this->store($request);
    }
}