<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ConfigGeneral;
use File;

class ConfigurationController extends Controller
{


    public function index()
    {
        $data = ConfigGeneral::first();
        return view('admin.generalConfig.general-configuration', compact('data'));
    }


    public function generalConfigUpdate(Request $request, $id)
    {
        $request->validate([
            'site_name' => 'nullable|string',
            'site_email' => 'nullable|email',
            'email' => 'nullable|email',
            'mobile' => 'nullable',
            'address' => 'nullable',
            'facebook' => 'nullable',
            'instagram' => 'nullable',
            'twitter' => 'nullable',
            'linkedin' => 'nullable',
            'youtube' => 'nullable',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_logo' => 'required|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_icon' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'tax' => 'numeric|between:0,999999.9'
        ]);
        $config = ConfigGeneral::findOrFail($id);
        $data = $request->all();

        $data['topbar_header'] = 0;
        if (!empty($request->topbar_header)) {
            $data['topbar_header'] = 1;
        }

        $logo_name = $request->hidden_logo;
        $logo = $request->file('logo');
        if($logo != '') {
            if ($config->logo != 'logo.jpg') {
                File::delete('storage/setting/'. $config->logo);
            }
            $logo_name = rand() . '.' . $logo->getClientOriginalName();
            $logo->move(public_path('storage/setting'), $logo_name);
            $logo_name = $logo_name;
        }

        $icon_name = $request->hidden_icon;
        $icon = $request->file('icon');
        if($icon != '') {
            if ($config->icon != 'icon.jpg') {
                File::delete('storage/setting/'. $config->icon);
            }
            $icon_name = rand() . '.' . $icon->getClientOriginalName();
            $icon->move(public_path('storage/setting'), $icon_name);
            $icon_name = $icon_name;
        }

        $data['logo'] = $logo_name;
        $data['icon'] = $icon_name;
        $config->update($data);
        return redirect()->back()->with('success','General configuration updated successfully.');
    }



}
