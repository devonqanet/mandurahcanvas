<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutFeature;
use Illuminate\Http\Request;

class AboutFeatureController extends Controller
{
    /**
     * Display all features
     */
    public function index()
    {
        $features = AboutFeature::orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.about-features.index', compact('features'));
    }

    /**
     * Store new feature
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string|max:100',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        AboutFeature::create($validated);

        return redirect()
            ->route('about-features.index')
            ->with('success', 'Feature added successfully!');
    }

    /**
     * Update existing feature
     */
    public function update(Request $request, AboutFeature $about_feature)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string|max:100',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $about_feature->update($validated);

        return redirect()
            ->route('about-features.index')
            ->with('success', 'Feature updated successfully!');
    }

    /**
     * Delete feature
     */
    public function destroy(AboutFeature $about_feature)
    {
        $about_feature->delete();

        return redirect()
            ->route('about-features.index')
            ->with('success', 'Feature deleted successfully!');
    }
}
