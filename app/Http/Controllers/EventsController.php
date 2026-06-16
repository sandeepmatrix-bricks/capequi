<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventsController extends Controller
{
    public function event_news_Show()
    {
        $event_list = DB::table('event_news')
            ->get();

        return view('admin.event-news.event_news_list', compact('event_list'));
    }
    public function event_news_add()
    {
        return view('admin.event-news.event-news-add');
    }
    
    
    public function event_news_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
            'event_date'=>'required',
        ]);

        $title = $request->input('title');
        $description = $request->input('description');
        $location = $request->input('location');
        $img_src = $request->file('img_src');
        $slug = $request->input('slug');
        $event_date = $request->input('event_date');
        $main_description = $request->input('main_description');


        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('event/image/'), $uploaded_img_src);
        }

        $values = array(
            'title' => $title,
            'location' => $location,
            'slug' => $slug,
            'description' => $description,
            'img_src' => $uploaded_img_src,
            'event_date' => $event_date,
            'main_description'=>$main_description
        );

        $insert_query  = DB::table('event_news')
            ->insert($values);

        return redirect()->route('event_news_Show');
    }
    public function event_news_edit($id)
    {
        $data_edit = DB::table('event_news')
            ->where('id', $id)
            ->first();
        return view('admin.event-news.event-news-edit', compact('data_edit'));
    }

    public function event_news_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'event_date'=>'required',
        ]);

        $title = $request->input('title');
        $slug = $request->input('slug');
        $old_slug = $request->input('old_slug');
        $location = $request->input('location');
        $event_date = $request->input('event_date');
        $description = $request->input('description');
        $img_src = $request->file('img_src');
        $old_img_src = $request->input('old_img_src');
        $main_description = $request->input('main_description');

        //	Slug
        if ($slug == $old_slug) {
            $updated_slug = $old_slug;
        } else {
            $updated_slug = $slug;
        }

        //	Image
        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('event/image/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }

        $values = array(
            'title' => $title,
            'slug' => $updated_slug,
            'location' => $location,
            'description' => $description,
            'img_src' => $uploaded_img_src,
            'event_date'=>$event_date,
            'main_description'=>$main_description
        );

        $update_query   = DB::table('event_news')
            ->where('id', '=', $id)
            ->update($values);

        return redirect()->route('event_news_Show');
    }
    public function event_news_destory($id)
    {
        $existingRecord = DB::table('event_news')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('event_news')
                ->where('id', $id)
                ->delete();

            return redirect()->route('event_news_Show')->with('status', 'Data deleted successfully');
        }
    }
    public function event_news_action($userId)
    {
        $user = DB::table('event_news')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = !$user->status;

            DB::table('event_news')
                ->where('id', $userId)
                ->update(['status' => $newStatus]);
        }

        return back();
    }

    public function event_news_home_action($userId)
    {
        $product = DB::table('event_news')->where('id', $userId)->first();

        if ($product) {
            // Toggle the 'home_status'
            $newHomeStatus = !$product->home_status;

            DB::table('event_news')
                ->where('id', $userId)
                ->update(['home_status' => $newHomeStatus]);
        }

        return back()->with('success', 'Home status updated successfully!');
    }
    
    public function event_news_images_show($id)
    {
        $event_id = $id;
        $fetch_event_images = DB::table('event_image')
                            ->where('event_id','=',$event_id)
                            ->get();
        return view('admin.event-news.event-images',compact('fetch_event_images','event_id'));
    }
    public function event_news_images_upload_insert(Request $request)
    {
        $event_id = $request->input('event_id');
    $old_image_upload = $request->input('old_image_upload');
    
    // If no images are uploaded, use the old image upload
    if ($request->hasFile('image_upload')) {
        // Initialize an empty array for storing image paths
        $image_uploads = [];
        
        foreach ($request->file('image_upload') as $image) {
            $timestamp = time();
            $image_name = $timestamp . '-' . str_replace(' ', '-', $image->getClientOriginalName());
            
            // Move the image to the desired location
            $image->move(public_path() . '/news-events/', $image_name);
            
            // Store the image name in the array
            $image_uploads[] = $image_name;
        }
        
        // Insert image data into the database
        foreach ($image_uploads as $image_upload) {
            $values = [
                'event_id' => $event_id,
                'image_upload' => $image_upload
            ];
            
            // Insert into the database
            DB::table('event_image')->insert($values);
        }
    } else {
        // If no new images are uploaded, use the old image
        $values = [
            'event_id' => $event_id,
            'image_upload' => $old_image_upload
        ];
        
        DB::table('event_image')->insert($values);
    }
    
    // Redirect back
    return redirect()->back();
    }
    public function event_news_images_destroy($id)
    {
        $destroy_image = DB::table('event_image')
                        ->where('id','=',$id)
                        ->delete();
        return redirect()->back();
    }
    
    
    
    public function event_priority_update(Request $request)
    {
        // dd($request);
        // dd($request->all());
        $event_id = $request->input('event_id');
        $priority = $request->input('priority');
        // dd($priority);
        $values = array('priority'=>$priority);
        // dd($values);
        
        $update_value = DB::table('event_news')
                        ->where('id','=',$event_id)
                        ->limit(1)
                        ->update($values);
        // dd($update_value);
        return redirect()->back();
    }
}
