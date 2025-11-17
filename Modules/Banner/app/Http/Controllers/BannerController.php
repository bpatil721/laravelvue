<?php

namespace Modules\Banner\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Banner\Models\Banner;


class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::get();
        return view('banner::index',compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('banner::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $data = $request->all();
        if($request->hasfile('image')){
            $file = $request->file('image');
            $fileExt = $file->getClientOriginalExtension();
            $fileName = 'banner'.time().'.'.$fileExt;
            $dest = 'upload/banner';
            $file->storeAs($dest,$fileName,'public');
        }
        $data['image'] = $fileName;
        Banner::create($data);
        return redirect()->route('admin.banner.index')->with('success', 'Banner added successfully');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('banner::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('banner::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
