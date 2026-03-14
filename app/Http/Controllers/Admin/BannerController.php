<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use File;

class BannerController extends Controller
{
    public function index(){
        $banners=Banner::all();
        return view('admin.banner.index',compact('banners'));
    }

    public function create()
    {
        // $categories = Category::all();
        // $products = Product::whereStatus(1)->whereNull('category_id')->get();
        // $product = Product::whereStatus(1)->get();
        return view('admin.banner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'name' => 'required|string|min:3|max:255',
            // 'link' => 'required|string|min:3|max:255',
            // 'description' => 'nullable|string',
            // 'image'=> 'nullable|image|mimes:jpeg,png,jpg',
            // 'icon'=> 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if($request->hasFile('desktop')){
            $fileImage = $request->file('desktop');
            $fileImageName = rand() . '.' . $fileImage->getClientOriginalName();
            $fileImage->storeAs('public/banner/',$fileImageName);
            $data['desktop'] = $fileImageName;
        }

        if($request->hasFile('mobile')){
            $fileIcon = $request->file('mobile');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->storeAs('public/banner/',$fileIconName);
            $data['mobile'] = $fileIconName;
        }

        $data['status'] = 0;
        if (!empty($request->status)) {
            $data['status'] = 1;
        }

        Banner::create($data);
        return redirect('/admin/banner')->with('success','Banner created successfully.');
    }

    public function toggle(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        if (!empty($request->status)) {
            $banner->update(['status' => 1]);
        } else {
            $banner->update(['status' => 0]);
        }
        return redirect('admin/banner')->with('success', 'Banner has been upadted successfully.');
    }


    public function show($id)
    {
        //
    }




    function delete($id)
    {
        $banner = Banner::find($id);
        $banner->delete();


    }


    function showData($id)
    {
        $banner = Banner::find($id);
        return view('admin/banner/edit', ['banner' => $banner]);

    }



    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'desktop'=> 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_icon' => 'required|string',
            'mobile' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_image' => 'required|string',
        ]);

        $banner = Banner::findOrFail($id);
        $data = $request->all();

        $image_name = $request->hidden_icon;
        $desktop = $request->file('desktop');
        if($desktop != '') {
            if ($banner->desktop != 'default.jpg') {
                File::delete('storage/banner/'. $banner->desktop);
            }
            $image_name = rand() . '.' . $desktop->getClientOriginalName();
            $desktop->move(public_path('storage/banner'), $image_name);
            $image_name = $image_name;
        }

        $icon_name = $request->hidden_image;
        $mobile = $request->file('mobile');
        if($mobile != '') {
            if ($banner->mobile != 'default.jpg') {
                File::delete('storage/banner/'. $banner->mobile);
            }
            $icon_name = rand() . '.' . $mobile->getClientOriginalName();
            $mobile->move(public_path('storage/banner'), $icon_name);
            $icon_name = $icon_name;
        }

        $data['status'] = 0;
        if (!empty($request->status)) {
            $data['status'] = 1;
        }

        $data['desktop'] = $image_name;
        $data['mobile'] = $icon_name;
        $banner->update($data);
        return redirect('admin/banner')->with('success', 'Banner has been successfully updated.');
    }

}
