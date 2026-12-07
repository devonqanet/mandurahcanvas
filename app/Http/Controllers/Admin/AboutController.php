<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutPage::first();

        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $about = AboutPage::first();

        $data = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_description' => 'nullable|string',

            'banner_image' => 'nullable|image|max:5120',
            'welcome_image' => 'nullable|image|max:5120',

            'phone' => 'nullable|string|max:30',
            'phone_display' => 'nullable|string|max:30',
            'quote_url' => 'nullable|url|max:2048',
            'quote_button_text' => 'nullable|string|max:100',

            'established_year' => 'nullable|string|max:10',
            'welcome_subtitle' => 'nullable|string|max:255',
            'welcome_heading' => 'nullable|string|max:255',
            'welcome_paragraphs' => 'nullable|string',

            'custom_image' => 'nullable|image|max:5120',
            'custom_small_image' => 'nullable|image|max:5120',
            'custom_subtitle' => 'nullable|string|max:255',
            'custom_heading' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string',
            'custom_bullet_points' => 'nullable|string',
            'custom_link_text' => 'nullable|string|max:255',
            'custom_link_url' => 'nullable|string|max:2048',

            'why_subtitle' => 'nullable|string|max:255',
            'why_heading' => 'nullable|string|max:255',
            'why_description' => 'nullable|string',

            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',

            'is_published' => 'nullable|boolean',
        ]);

        $imageFields = [
            'banner_image',
            'welcome_image',
            'custom_image',
            'custom_small_image',
        ];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                if ($about && $about->$field) {
                    // Storage::disk('public')->delete($about->$field);

                    $oldImagePath = public_path('images/aboutpage/' . $about->$field);
                
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                $data[$field] = Userhelper::imageuploadHelper($request->file($field), 'aboutpage');
            }
        }

        $data['welcome_paragraphs'] = array_values(array_filter(
            preg_split('/\r\n|\r|\n/', $request->input('welcome_paragraphs', ''))
        ));

        $data['custom_bullet_points'] = array_values(array_filter(
            preg_split('/\r\n|\r|\n/', $request->input('custom_bullet_points', ''))
        ));

        $data['is_published'] = $request->boolean('is_published');

        if (!$about) {
            $about = new AboutPage();
        }

        $about->fill($data);
        $about->save();

        return redirect()
            ->route('about.index')
            ->with('success', 'About Us updated successfully!');
    }
}
