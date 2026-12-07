<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('page_name')),
        ]);
    
        $validated = $request->validate([
            'page_name'        => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:pages,slug',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string',
            'meta_description' => 'nullable|string|max:500',
            'canonical_url'    => 'nullable|url|max:255',
            'status'           => 'required|boolean',
        ]);
    
        Page::create($validated);
    
        return redirect()
            ->route('pages.index')
            ->with('success', 'Page SEO created successfully.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('page_name')),
        ]);
    
        $validated = $request->validate([
            'page_name'        => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'meta_title'       => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string',
            'meta_description' => 'nullable|string|max:500',
            'canonical_url'    => 'nullable|url|max:255',
            'status'           => 'required|boolean',
        ]);
    
        $page->update($validated);
    
        return redirect()
            ->route('pages.index')
            ->with('success', 'Page SEO updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page SEO deleted successfully.');
    }
}