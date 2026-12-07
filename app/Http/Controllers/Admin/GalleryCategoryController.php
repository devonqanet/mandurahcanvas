<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryCategoryController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::withCount('images')
            ->latest()
            ->paginate(15);

        return view(
            'admin.gallery.categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        return view('admin.gallery.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean'
        ]);

        GalleryCategory::create([
            'name' => $request->name,
            'slug' => $this->generateSlug($request->name),
            'status' => $request->status
        ]);

        return redirect()
            ->route('gallery-categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function edit(GalleryCategory $gallery_category)
    {
        return view(
            'admin.gallery.categories.edit',
            compact('gallery_category')
        );
    }

    public function update(
        Request $request,
        GalleryCategory $gallery_category
    ) {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean'
        ]);

        $gallery_category->update([
            'name' => $request->name,
            'slug' => $this->generateSlug(
                $request->name,
                $gallery_category->id
            ),
            'status' => $request->status
        ]);

        return redirect()
            ->route('gallery-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(GalleryCategory $gallery_category)
    {
        $gallery_category->delete();

        return back()->with(
            'success',
            'Category and associated images deleted.'
        );
    }

    public function toggleStatus(GalleryCategory $gallery_category)
    {
        $gallery_category->update([
            'status' => !$gallery_category->status
        ]);

        return back()->with('success', 'Category status updated.');
    }

    private function generateSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            GalleryCategory::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}