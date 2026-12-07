<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Helpers\Userhelper;

class BlogController extends Controller
{
    // All blogs
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('admin.blogs.index', compact('blogs'));
    }

    // Add blog form
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Save blog
    public function store(Request $request)
    { 
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|max:255|unique:blogs,slug',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'alt_text' => 'nullable|max:255',
            'short_description' => 'required',
            'content' => 'required',
            'category' => 'required|max:100',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:500',
            'published_at' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['title']
        );

        if ($request->hasFile('image')) {
            $validated['image'] = Userhelper::imageuploadHelper(
                $request->file('image'),
                'blogs'
            );
        }

        // $validated['content'] = clean($validated['content']);

        Blog::create($validated);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog added successfully!');
    }

    // Edit blog
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => [
                'nullable',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog->id),
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'alt_text' => 'nullable|max:255',
            'short_description' => 'required',
            'content' => 'required',
            'category' => 'required|max:100',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:500',
            'published_at' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['title']
        );

        if ($request->hasFile('image')) {
            
            if ($blog->image) {
                $oldPath = public_path('images/blogs/' . $blog->image);
    
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $validated['image'] = Userhelper::imageuploadHelper(
                $request->file('image'),
                'blogs'
            );
        }

        // $validated['content'] = clean($validated['content']);

        $blog->update($validated);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    // Delete blog
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            $oldPath = public_path('images/blogs/' . $blog->image);

            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }
}
