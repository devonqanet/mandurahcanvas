<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\Homecustdesign;
use App\Models\Homewelcome;
use App\Models\Whychooseus;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function feature_index()
    {
        $features = Feature::latest()->paginate(10);
        
        return view('admin.features.index', compact('features'));
    }

    public function feature_create()
    {
        return view('admin.features.create');
    }

    public function feature_store(Request $request)
    {
        $request->validate([
            'featuretitle' => 'required|string|max:255',
            'featuredesc' => 'required',
            'featureicon' => 'required|string|max:255',
            'featurestatus' => 'required'
        ]);

        $feature = new Feature;

        $feature->title = $request->featuretitle;
        $feature->description = $request->featuredesc;
        $feature->icon = $request->featureicon;
        $feature->status = $request->featurestatus;
    
        if($feature->save())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Feature created successfully!',
                'redirect_url' => route('feature.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        } 
    }

    public function feature_edit($id)
    {
        $feature = Feature::find($id);
        return view('admin.features.edit', compact('feature'));
    }

    public function feature_update(Request $request, $id)
    {
        $request->validate([
            'featuretitle' => 'required|string|max:255',
            'featuredesc' => 'required',
            'featureicon' => 'required|string|max:255',
            'featurestatus' => 'required'
        ]);

        $feature = Feature::find($id);
    
        $feature->title = $request->featuretitle;
        $feature->description = $request->featuredesc;
        $feature->icon = $request->featureicon;
        $feature->status = $request->featurestatus;
    
        if($feature->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Feature updated successfully!',
                'redirect_url' => route('feature.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        }
    }

    public function feature_delete($id)
    {
        $feature = Feature::find($id);

        $feature->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Feature deleted successfully!',
            'redirect_url' => route('feature.index')
        ]);
        // return back()->with('success', 'Banner deleted successfully!');
    }

    // Home Welcome Section

    public function homewelcome_index()
    {
        $homewelcomes = Homewelcome::latest()->paginate(10);
        
        return view('admin.homewelcome.index', compact('homewelcomes'));
    }

    public function homewelcome_create()
    {
        return view('admin.homewelcome.create');
    }

    public function homewelcome_store(Request $request)
    {
        $request->validate([
            'hmwlcmimgcnt' => 'required',
            'hmwlcmcnt' => 'required',
            'homewelcomeimage' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homewelcomestatus' => 'required'
        ]);

        $homewelcome = new Homewelcome;

        if($request->has('homewelcomeimage'))
        {
            $homewelcome->image = Userhelper::imageuploadHelper($request->file('homewelcomeimage'), 'homewelcomes');
        }

        $homewelcome->imagecontent = $request->hmwlcmimgcnt;
        $homewelcome->maincontent = $request->hmwlcmcnt; 
        $homewelcome->button_text_one = $request->buttontxtone;
        $homewelcome->button_url_one = $request->buttonurlone;
        $homewelcome->button_text_two = $request->buttontxttwo;
        $homewelcome->button_url_two = $request->buttonurltwo;
        $homewelcome->status = $request->homewelcomestatus;
    
        if($homewelcome->save())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data created successfully!',
                'redirect_url' => route('homewelcome.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        } 
    }

    public function homewelcome_edit($id)
    {
        $homewelcome = Homewelcome::find($id);
        return view('admin.homewelcome.edit', compact('homewelcome'));
    }

    public function homewelcome_update(Request $request, $id)
    {
        $request->validate([
            'hmwlcmimgcnt' => 'required',
            'hmwlcmcnt' => 'required',
            'homewelcomeimage' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homewelcomestatus' => 'required'
        ]);

        $homewelcome = Homewelcome::find($id);
    
        if($request->has('homewelcomeimage'))
        {
            // Delete old image if it exists
            if (!empty($homewelcome->image)) {
                $oldImagePath = public_path('images/homewelcomes/' . $homewelcome->image);
            
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $homewelcome->image = Userhelper::imageuploadHelper($request->file('homewelcomeimage'), 'homewelcomes');
        }

        $homewelcome->imagecontent = $request->hmwlcmimgcnt;
        $homewelcome->maincontent = $request->hmwlcmcnt; 
        $homewelcome->button_text_one = $request->buttontxtone;
        $homewelcome->button_url_one = $request->buttonurlone;
        $homewelcome->button_text_two = $request->buttontxttwo;
        $homewelcome->button_url_two = $request->buttonurltwo;
        $homewelcome->status = $request->homewelcomestatus;
    
        if($homewelcome->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data updated successfully!',
                'redirect_url' => route('homewelcome.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        }
    }

    public function homewelcome_delete($id)
    {
        $homewelcome = Homewelcome::find($id);
    
        if (!empty($homewelcome->image)) {
            $oldImagePath = public_path('images/homewelcomes/' . $homewelcome->image);
        
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $homewelcome->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Data deleted successfully!',
            'redirect_url' => route('homewelcome.index')
        ]);
        // return back()->with('success', 'Banner deleted successfully!');
    }

    // Home Custom Design Section

    public function homecustdsgn_index()
    {
        $homecustdsgns = Homecustdesign::latest()->paginate(10);
        
        return view('admin.homecustdsgn.index', compact('homecustdsgns'));
    }

    public function homecustdsgn_create()
    {
        return view('admin.homecustdsgn.create');
    }

    public function homecustdsgn_store(Request $request)
    {
        $request->validate([
            'hmcstdsgncnt' => 'required',
            'homecustdsgnmainimage' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homecustdsgnsmallimage' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homecustdsgnstatus' => 'required'
        ]);

        $homecustdsgn = new Homecustdesign;

        if($request->has('homecustdsgnmainimage'))
        {
            $homecustdsgn->mainimage = Userhelper::imageuploadHelper($request->file('homecustdsgnmainimage'), 'homecustdesign');
        }

        if($request->has('homecustdsgnsmallimage'))
        {
            $homecustdsgn->smallimage = Userhelper::imageuploadHelper($request->file('homecustdsgnsmallimage'), 'homecustdesign');
        }

        $homecustdsgn->content = $request->hmcstdsgncnt;
        $homecustdsgn->button_text = $request->buttontxt;
        $homecustdsgn->button_url = $request->buttonurl;
        $homecustdsgn->status = $request->homecustdsgnstatus;
    
        if($homecustdsgn->save())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data created successfully!',
                'redirect_url' => route('homecustdsgn.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        } 
    }

    public function homecustdsgn_edit($id)
    {
        $homecustdsgn = Homecustdesign::find($id);
        return view('admin.homecustdsgn.edit', compact('homecustdsgn'));
    }

    public function homecustdsgn_update(Request $request, $id)
    {  
        $request->validate([
            'hmcstdsgncnt' => 'nullable',
            'homecustdsgnmainimage' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homecustdsgnsmallimage' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'homecustdsgnstatus' => 'nullable'
        ]);

        $homecustdsgn = Homecustdesign::find($id);
    
        if($request->has('homecustdsgnmainimage'))
        {
             // Delete old image if it exists
            if (!empty($homecustdsgn->mainimage)) {
                $oldImagePath = public_path('images/homecustdesign/' . $homecustdsgn->mainimage);
            
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $homecustdsgn->mainimage = Userhelper::imageuploadHelper($request->file('homecustdsgnmainimage'), 'homecustdesign');
        }

        if($request->has('homecustdsgnsmallimage'))
        {
             // Delete old image if it exists
            if (!empty($homecustdsgn->smallimage)) {
                $oldImagePath = public_path('images/homecustdesign/' . $homecustdsgn->smallimage);
            
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $homecustdsgn->smallimage = Userhelper::imageuploadHelper($request->file('homecustdsgnsmallimage'), 'homecustdesign');
        }

        $homecustdsgn->content = $request->hmcstdsgncnt;
        $homecustdsgn->button_text = $request->buttontxt;
        $homecustdsgn->button_url = $request->buttonurl;
        $homecustdsgn->status = $request->homecustdsgnstatus;
    
        if($homecustdsgn->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data updated successfully!',
                'redirect_url' => route('homecustdsgn.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        }
    }

    public function homecustdsgn_delete($id)
    {
        $homecustdsgn = Homecustdesign::find($id);
    
        if (!empty($homecustdsgn->mainimage)) {
            $oldImagePath = public_path('images/homecustdesign/' . $homecustdsgn->mainimage);
        
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        if (!empty($homecustdsgn->smallimage)) {
            $oldImagePath = public_path('images/homecustdesign/' . $homecustdsgn->smallimage);
        
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $homecustdsgn->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Data deleted successfully!',
            'redirect_url' => route('homecustdsgn.index')
        ]);
        // return back()->with('success', 'Banner deleted successfully!');
    }

    // Home Why Choose Section

    public function whychoose_index()
    {
        $whychoosesus = Whychooseus::latest()->paginate(10);
        
        return view('admin.whychooseus.index', compact('whychoosesus'));
    }

    public function whychoose_create()
    {
        return view('admin.whychooseus.create');
    }

    public function whychoose_store(Request $request)
    {
        $request->validate([
            'whychoosetitle' => 'required',
            'whychoosesubtitle' => 'required',
            'whychooseicon' => 'required',
            'whychoosecontent' => 'required',
            'whychoosestatus' => 'required'
        ]);

        $whychooseus = new Whychooseus;

        $whychooseus->title = $request->whychoosetitle;
        $whychooseus->subtitle = $request->whychoosesubtitle;
        $whychooseus->icon = $request->whychooseicon;
        $whychooseus->content = $request->whychoosecontent;
        $whychooseus->status = $request->whychoosestatus;
    
        if($whychooseus->save())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data created successfully!',
                'redirect_url' => route('whychoose.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        } 
    }

    public function whychoose_edit($id)
    {
        $whychooseus = Whychooseus::find($id);
        return view('admin.whychooseus.edit', compact('whychooseus'));
    }

    public function whychoose_update(Request $request, $id)
    {
        $request->validate([
            'whychoosetitle' => 'required',
            'whychoosesubtitle' => 'required',
            'whychooseicon' => 'required',
            'whychoosecontent' => 'required',
            'whychoosestatus' => 'required'
        ]);

        $whychooseus = Whychooseus::find($id);
    
        $whychooseus->title = $request->whychoosetitle;
        $whychooseus->subtitle = $request->whychoosesubtitle;
        $whychooseus->icon = $request->whychooseicon;
        $whychooseus->content = $request->whychoosecontent;
        $whychooseus->status = $request->whychoosestatus;
    
        if($whychooseus->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Data updated successfully!',
                'redirect_url' => route('whychoose.index')
            ]);
            // return redirect()->to(route('banner.index'))->with('success', 'Banner created successfully!');
        }
    }

    public function whychoose_delete($id)
    {
        $whychooseus = Whychooseus::find($id);
    
        $whychooseus->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Data deleted successfully!',
            'redirect_url' => route('whychoose.index')
        ]);
        // return back()->with('success', 'Banner deleted successfully!');
    }
}
