<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Banner extends Controller
{
    public function banner_Show()
    {
        //echo 'welcome';exit;
        $banner_list = DB::table('banner')
            ->get();

        return view('admin.banner.banner_list', compact('banner_list'));
    }
    public function banner_add()
    {
        return view('admin.banner.banner-add');
    }
    public function banner_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            // 'sub_title' => 'required',
            'description' => 'required',
            'img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
        ]);

        $title = $request->input('title');
        // $sub_title = $request->input('sub_title');
        $description = $request->input('description');
        $img_src = $request->file('img_src');


        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('banner/image/'), $uploaded_img_src);
        }

        $values = array(
            'title' => $title,
            // 'sub_title' => $sub_title,
            'description' => $description,
            'img_src' => $uploaded_img_src,
        );

        $insert_query  = DB::table('banner')
            ->insert($values);

        return redirect()->route('banner_Show');
    }
    public function banner_edit($id)
    {
        $data_edit = DB::table('banner')
            ->where('id', $id)
            ->first();
        return view('admin.banner.banner-edit', compact('data_edit'));
    }

    public function banner_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            // 'sub_title' => 'required',
            'description' => 'required',
        ]);

        $title = $request->input('title');
        // $sub_title = $request->input('sub_title');
        $description = $request->input('description');
        $img_src = $request->file('img_src');
        $old_img_src = $request->input('old_img_src');
       

        //	Image
        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('banner/image/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }

        $values = array(
            'title' => $title,
            // 'sub_title' => $sub_title,
            'description' => $description,
            'img_src' => $uploaded_img_src,
        );

        $update_query   = DB::table('banner')
            ->where('id', '=', $id)
            ->update($values);

        return redirect()->route('banner_Show');
    }
    public function banner_destory($id)
    {
        $existingRecord = DB::table('banner')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('banner')
                ->where('id', $id)
                ->delete();

            return redirect()->route('banner_Show')->with('status', 'Data deleted successfully');
        }
    }
    public function banner_action($userId)
    {
        $user = DB::table('banner')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = !$user->status;

            DB::table('banner')
                ->where('id', $userId)
                ->update(['status' => $newStatus]);
        }

        return back();
    }
    public function inner_page_banner_Show()
    {
        $fetch_inner_page_banner = DB::table('inner_page_banners')
                                ->get();
        return view('admin.banner.inner-page-banner',compact('fetch_inner_page_banner'));
    }
    public function inner_page_banner_insert(Request $request)
    {
        $page_title = $request->input('page_title');
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/assets/frontend/images/breadcrumb/', $image_upload1);
			}
        $values = array('image_upload'=>$image_upload1,'page_title'=>$page_title);
        
        $insert_values = DB::table('inner_page_banners')
                        ->insert($values);
        return redirect()->back();
    }
    public function inner_page_banner_edit_Show($id)
    {
        $banner_id = $id;
        $fetch_inner_page_banner = DB::table('inner_page_banners')
                                ->where('id','=',$banner_id)
                                ->first();
        return view('admin.banner.inner-page-banner-edit',compact('fetch_inner_page_banner','banner_id'));
    }
    public function inner_page_banner_edit_update(Request $request)
    {
        $banner_id = $request->input('banner_id');
      $page_title = $request->input('page_title');
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/assets/frontend/images/breadcrumb/', $image_upload1);
			}
        $values = array('image_upload'=>$image_upload1,'page_title'=>$page_title);
        
        $insert_values = DB::table('inner_page_banners')
                        ->where('id','=',$banner_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->route('inner_page_banner_Show');  
    }
    public function inner_page_banner_destory($id)
    {
        $banner_id = $id;
        
        $delete_record = DB::table('inner_page_banners')
                    ->where('id','=',$banner_id)
                    ->delete();
        return redirect()->back();
    }
}
