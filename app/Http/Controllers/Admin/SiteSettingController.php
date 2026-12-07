<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::current();

        return view('admin.site-settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {   
        $setting = SiteSetting::current();

        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postcode' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',

            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',

            'booking_url' => 'nullable|url|max:2048',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'google_map_url' => 'nullable|max:2048',

            'contact_heading' => 'nullable|string|max:255',
            'contact_description' => 'nullable|string',

            'contact_banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'header_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'footer_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'certificate_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'footer_content' => 'nullable|string'
        ]);

        if ($request->hasFile('contact_banner')) {

            if ($setting->contact_banner) {
                // Storage::disk('public')->delete($setting->contact_banner);
                $oldImagePath = public_path('images/contactpage/' . $setting->contact_banner);
                
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $validated['contact_banner'] = Userhelper::imageuploadHelper($request->file('contact_banner'), 'contactpage');
        
        }
        
        if ($request->hasFile('header_logo')) {

            if ($setting->header_logo) {
                // Storage::disk('public')->delete($setting->contact_banner);
                $oldImagePath = public_path('images/logo/' . $setting->header_logo);
                
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $validated['header_logo'] = Userhelper::imageuploadHelper($request->file('header_logo'), 'logo');
        
        }
        
        if ($request->hasFile('footer_logo')) {

            if ($setting->footer_logo) {
                // Storage::disk('public')->delete($setting->contact_banner);
                $oldImagePath = public_path('images/logo/' . $setting->footer_logo);
                
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $validated['footer_logo'] = Userhelper::imageuploadHelper($request->file('footer_logo'), 'logo');
        
        }
        
        if ($request->hasFile('certificate_image')) {

            if ($setting->certificate_image) {
                // Storage::disk('public')->delete($setting->contact_banner);
                $oldImagePath = public_path('images/certificate/' . $setting->certificate_image);
                
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $validated['certificate_image'] = Userhelper::imageuploadHelper($request->file('certificate_image'), 'certificate');
        
        }

        $setting->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Site settings updated successfully!');
    }
}