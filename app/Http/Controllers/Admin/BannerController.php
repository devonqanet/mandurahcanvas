<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;


class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->latest()->paginate(10);
        
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bannertitle' => 'required|string|max:255',
            'bannerdesc' => 'required',
            'bannerimage' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sortorder' => 'required',
            'sort_order' => 'integer',
            'bannerpage' => 'required'
        ]);

        $banner = new Banner;

        $banner->title = $request->bannertitle;
        $banner->description = $request->bannerdesc;

        if($request->has('bannerimage'))
        {
            $banner->image = Userhelper::imageuploadHelper($request->file('bannerimage'), 'banners');
        }
        
        $banner->button_text_one = $request->buttontxtone;
        $banner->button_url_one = $request->buttonurlone;
        $banner->button_text_two = $request->buttontxttwo;
        $banner->button_url_two = $request->buttonurltwo;
        $banner->page = $request->bannerpage;
        $banner->sort_order = $request->sortorder;
        $banner->status = $request->bannerstatus;
    
        if($banner->save())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Banner created successfully!',
                'redirect_url' => route('banner.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        } 
    }

    public function edit($id)
    {
        $banner = Banner::find($id);
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'bannertitle' => 'required|string|max:255',
            'bannerdesc' => 'required',
            'bannerimage' => 'nullable |image|mimes:jpeg,png,jpg,webp|max:2048',
            'bannerpage' => 'required',
            'sortorder' => 'required',
            'sort_order' => 'integer'
        ]);

        $banner = Banner::find($id);
    
        $banner->title = $request->bannertitle;
        $banner->description = $request->bannerdesc;

        if($request->has('bannerimage'))
        {
            // Delete old image if it exists
            if (!empty($banner->image)) {
                $oldImagePath = public_path('images/banners/' . $banner->image);
            
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $banner->image = Userhelper::imageuploadHelper($request->file('bannerimage'), 'banners');
        }
        
        $banner->button_text_one = $request->buttontxtone;
        $banner->button_url_one = $request->buttonurlone;
        $banner->button_text_two = $request->buttontxttwo;
        $banner->button_url_two = $request->buttonurltwo;
        $banner->page = $request->bannerpage;
        $banner->sort_order = $request->sortorder;
        $banner->status = $request->bannerstatus;
    
        if($banner->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Banner updated successfully!',
                'redirect_url' => route('banner.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        }
    }

    public function delete($id)
    {
        $banner = Banner::find($id);
    
        if (!empty($banner->image)) {
            $oldImagePath = public_path('images/banners/' . $banner->image);
        
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $banner->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Banner deleted successfully!',
            'redirect_url' => route('banner.index')
        ]);
        // return back()->with('success', 'Banner deleted successfully!');
    }
}
