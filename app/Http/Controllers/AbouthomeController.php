<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AbouthomeController extends Controller
{
    public function about_home_Show()
    {
        $about_home_list = DB::table('about_home')
            ->get();

        return view('admin.about-home.about_home_list', compact('about_home_list'));
    }
   
    public function about_home_edit($id)
    {
        $data_edit = DB::table('about_home')
            ->where('id', $id)
            ->first();
        return view('admin.about-home.about-home-edit', compact('data_edit'));
    }

    public function about_home_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'description' => 'required',
        ]);

        $title = $request->input('title');
        $sub_title = $request->input('sub_title');
        $description = $request->input('description');
        $img_src = $request->file('img_src');
        $old_img_src = $request->input('old_img_src');

       

        //	Image
        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('about/home/image/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }

        $values = array(
            'title' => $title,
            'sub_title' => $sub_title,
            'description' => $description,
            'img_src' => $uploaded_img_src,
        );

        $update_query   = DB::table('about_home')
            ->where('id', '=', $id)
            ->update($values);

        return redirect()->route('about_home_Show');
    }


    // -------------about-image----------

    public function about_image_Show()
    {
        $about_image_list = DB::table('about_image')
            ->get();

        return view('admin.about-home.about_image_list', compact('about_image_list'));
    }

    public function about_image_edit($id)
    {
        $data_edit = DB::table('about_image')
            ->where('id', $id)
            ->first();
        return view('admin.about-home.about-image-edit', compact('data_edit'));
    }

    public function about_image_update(Request $request, $id)
    {

        // $request->validate([
        //     'title' => 'required',
        //     'sub_title' => 'required',
        //     'description' => 'required',
        // ]);

        $img_src = $request->file('img_src');
        $old_img_src = $request->input('old_img_src');

       

        //	Image
        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('about/image/image/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }

        $values = array(
            'img_src' => $uploaded_img_src,
        );

        $update_query   = DB::table('about_image')
            ->where('id', '=', $id)
            ->update($values);

            return redirect()->route('about_image_Show');
    }
    
}
