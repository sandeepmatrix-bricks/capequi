<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductApplication extends Controller
{
    public function product_application_Show()
    {
        $product_application_list = DB::table('products_application')
            ->get();

        return view('admin.products-application.products_application_list', compact('product_application_list'));
    }
    public function product_application_add()
    {
        return view('admin.products-application.add-application');
    }
    public function product_application_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
        ]);

        $title = $request->input('title');
        $description = $request->input('description');
        $short_description = $request->input('short_description');
        $img_src = $request->file('img_src');
        $slug = $request->input('slug');


        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('product_application/image/'), $uploaded_img_src);
        }

        $values = array(
            'title' => $title,
            'slug' => $slug,
            'short_description' => $short_description,
            'description' => $description,
            'img_src' => $uploaded_img_src
        );

        $insert_query     = DB::table('products_application')
            ->insert($values);

        return redirect()->route('product_application_Show');
    }

    public function product_application_edit($id)
    {
        $data_edit = DB::table('products_application')
            ->where('id', $id)
            ->first();
        return view('admin.products-application.edit-application', compact('data_edit'));
    }

    public function product_application_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            // 'img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
        ]);

        $title = $request->input('title');
        $slug = $request->input('slug');
        $old_slug = $request->input('old_slug');
        $short_description = $request->input('short_description');
        $description = $request->input('description');
        $img_src = $request->file('img_src');
        $old_img_src = $request->input('old_img_src');

        //	Slug
        if ($slug == $old_slug) {
            $updated_slug = $old_slug;
        } else {
            $updated_slug = $slug;
        }

        //	Image
        if ($request->hasFile('img_src')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('product_application/image/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }


        $values = array(
            'title' => $title,
            'slug' => $updated_slug,
            'short_description' => $short_description,
            'description' => $description,
            'img_src' => $uploaded_img_src
        );

        $update_query     = DB::table('products_application')
            ->where('id', '=', $id)
            ->update($values);

        return redirect()->route('product_application_Show');
    }

    public function product_application_destory($id)
    {
        $existingRecord = DB::table('products_application')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('products_application')
                ->where('id', $id)
                ->delete();

            return redirect()->route('product_application_Show')->with('status', 'Data deleted successfully');
        }
    }
    public function product_application_action($userId)
    {
        $product = DB::table('products_application')->where('id', $userId)->first();

        if ($product) {
            // Toggle the 'status'
            $newStatus = !$product->status;

            DB::table('products_application')
                ->where('id', $userId)
                ->update(['status' => $newStatus]);
        }

        return back()->with('success', 'Status updated successfully!');
    }

    public function product_application_home_action($userId)
    {
        $product = DB::table('products_application')->where('id', $userId)->first();

        if ($product) {
            // Toggle the 'home_status'
            $newHomeStatus = !$product->home_status;

            DB::table('products_application')
                ->where('id', $userId)
                ->update(['home_status' => $newHomeStatus]);
        }

        return back()->with('success', 'Home status updated successfully!');
    }

    //  --------------sub-application------------------

    public function product_sub_application_add($id)
    {
        $product_application_id = $id;

        $show_pannel = DB::table('products_application')
            ->where('id', $product_application_id)
            ->first();

        $list_product_sub_appli = DB::table('sub_application')
            ->where('product_application_id', $product_application_id)
            ->get();

        return view('admin.products-application.sub_application', compact('product_application_id', 'show_pannel', 'list_product_sub_appli'));
    }

    public function product_sub_application_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $data = DB::table('sub_application')->insert([
            'product_application_id' => $request->product_application_id,
            'title' =>  $request->title,
        ]);

        if ($data) {
            return redirect()->back();
            /*return redirect()->route('Product_index')->with('status', 'Data inserted successfully');*/
        }
    }
    public function product_sub_application_edit($id)
    {
        $sub_appli_edit = DB::table('sub_application')
            ->where('id', $id)
            ->first();

        return view('admin.products-application.sub_application-edit', compact('sub_appli_edit'));
    }

    public function product_sub_application_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
        ]);

        $existingRecord = DB::table('sub_application')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('sub_application')->where('id', $id)->update([
                'title' =>  $request->title,
            ]);

            return redirect()->route('product_sub_application_add', ['id' => $existingRecord->product_application_id])->with('status', 'Data updated successfully');
        }
    }

    public function product_sub_application_destory($id)
    {
        $product_application_id = $id;

        $delete_query   = DB::table('sub_application')
            ->where('id', $product_application_id)
            ->delete();

        return redirect()->back();
    }

    public function product_sub_application_action($sub_id)
    {

        $subApplication = DB::table('sub_application')
            ->where('id', $sub_id)
            ->first();


        if ($subApplication) {
            $newStatus = !$subApplication->status;

            DB::table('sub_application')
                ->where('id', $sub_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }

    //  ---------------application-category------------------

    public function product_application_category_add($id)
    {
        $product_application_id = $id;

        $show_list = DB::table('products_application')
            ->where('id', $product_application_id)
            ->first();

        $list_category = DB::table('products_category')
            ->where('status', '1')
            ->get();

        $list_appli_category = DB::table('application_category')
            ->Join('products_category', 'application_category.category_id', '=', 'products_category.id')
            ->where('application_category.product_application_id', $product_application_id)
            ->select('application_category.*', 'products_category.title')
            ->get();


        return view('admin.products-application.application_category', compact('product_application_id', 'show_list', 'list_appli_category', 'list_category'));
    }
    public function product_application_category_store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
        ]);

        $data = DB::table('application_category')->insert([
            'category_id' => $request->category_id,
            'product_application_id' => $request->product_application_id,
        ]);

        if ($data) {
            return back();
        }
    }

    public function product_application_category_edit($id)
    {
        $app_cat = DB::table('products_category')
            ->where('status', '1')
            ->get();

        $app_cat_edit = DB::table('application_category')
            ->where('id', $id)
            ->first();
        return view('admin.products-application.application_category-edit', compact('app_cat', 'app_cat_edit'));
    }

    public function product_application_category_update(Request $request, $id)
    {

        $request->validate([
            'category_id' => 'required',
        ]);

        $existingRecord = DB::table('application_category')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('application_category')->where('id', $id)->update([
                'category_id' => $request->category_id,
            ]);

            return redirect()->route('product_application_category_add', ['id' => $existingRecord->product_application_id]);
        }
    }

    public function product_application_category_destory($id)
    {
        $existingRecord = DB::table('application_category')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('application_category')
                ->where('id', $id)
                ->delete();

            return back();
        }
    }

    public function product_application_category_action($app_id)
    {

        $application = DB::table('application_category')
            ->where('id', $app_id)
            ->first();


        if ($application) {
            $newStatus = !$application->status;

            DB::table('application_category')
                ->where('id', $app_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }

    //  ---------------list-application------------------

    public function list_application_add($id)
    {
        $product_application_id = $id;

        $show_list = DB::table('products_application')
            ->where('id', $product_application_id)
            ->first();


        $list_application = DB::table('list_application')
            ->where('product_application_id', $product_application_id)
            ->get();


        return view('admin.products-application.list-application', compact('product_application_id', 'show_list', 'list_application'));
    }
    public function list_application_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $data = DB::table('list_application')->insert([
            'title' => $request->title,
            'product_application_id' => $request->product_application_id,
        ]);

        if ($data) {
            return back();
        }
    }

    public function list_application_edit($id)
    {

        $app_edit = DB::table('list_application')
            ->where('id', $id)
            ->first();
        return view('admin.products-application.list-application-edit', compact('app_edit'));
    }

    public function list_application_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
        ]);

        $existingRecord = DB::table('list_application')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('list_application')->where('id', $id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('list_application_add', ['id' => $existingRecord->product_application_id]);
        }
    }

    public function list_application_destory($id)
    {
        $existingRecord = DB::table('list_application')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('list_application')
                ->where('id', $id)
                ->delete();

            return back();
        }
    }

    public function list_application_action($app_id)
    {

        $application = DB::table('list_application')
            ->where('id', $app_id)
            ->first();


        if ($application) {
            $newStatus = !$application->status;

            DB::table('list_application')
                ->where('id', $app_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }

    //  ---------------application-brand------------------

    public function brand_application_add($id)
    {
        $product_application_id = $id;

        $show_list = DB::table('products_application')
            ->where('id', $product_application_id)
            ->first();

        $list_brand = DB::table('products_brands')
            ->where('status', '1')
            ->get();

        $list_appli_brands = DB::table('application_brands')
            ->Join('products_brands', 'application_brands.brand_id', '=', 'products_brands.id')
            ->where('application_brands.product_application_id', $product_application_id)
            ->select('application_brands.*', 'products_brands.title')
            ->get();


        return view('admin.products-application.brand-application', compact('product_application_id', 'show_list', 'list_appli_brands', 'list_brand'));
    }
    public function brand_application_store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required',
        ]);

        $data = DB::table('application_brands')->insert([
            'brand_id' => $request->brand_id,
            'product_application_id' => $request->product_application_id,
        ]);

        if ($data) {
            return back();
        }
    }

    public function brand_application_edit($id)
    {
        $app_brands = DB::table('products_brands')
            ->where('status', '1')
            ->get();

        $app_brands_edit = DB::table('application_brands')
            ->where('id', $id)
            ->first();
        return view('admin.products-application.brand-application-edit', compact('app_brands', 'app_brands_edit'));
    }

    public function brand_application_update(Request $request, $id)
    {

        $request->validate([
            'brand_id' => 'required',
        ]);

        $existingRecord = DB::table('application_brands')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('application_brands')->where('id', $id)->update([
                'brand_id' => $request->brand_id,
            ]);

            return redirect()->route('brand_application_add', ['id' => $existingRecord->product_application_id]);
        }
    }

    public function brand_application_destory($id)
    {
        $existingRecord = DB::table('application_brands')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('application_brands')
                ->where('id', $id)
                ->delete();

            return back();
        }
    }

    public function brand_application_action($app_id)
    {

        $application = DB::table('application_brands')
            ->where('id', $app_id)
            ->first();


        if ($application) {
            $newStatus = !$application->status;

            DB::table('application_brands')
                ->where('id', $app_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }
    public function product_application_furnace_Show($id)
    {
        $fetch_application_furnace = DB::table('application_furnace')
                                    ->get();
        return view('admin.products-application.product-application-furnace-show',compact('fetch_application_furnace'));
    }
    public function product_application_furnace_insert_data(Request $request)
    {
        
        $application_id = $request->input('application_id');
        $description = $request->input('description');
        
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/application/furnace/', $image_upload1);
			}
			
		$values = array('application_id'=>$application_id,'image_upload'=>$image_upload1,'description'=>$description);
		
		$insert_values = DB::table('application_furnace')
		                ->insert($values);
		 return redirect()->back();
    }
    public function product_application_furnace_edit_Show($id)
    {
        $fetch_application_furnace = DB::table('application_furnace')
                                    ->where('id','=',$id)
                                    ->first();
        return view('admin.products-application.product-application-furnace-edit-show',compact('fetch_application_furnace'));
    }
    public function product_application_furnace_edit_update(Request $request)
    {
        
        $furnace_id = $request->input('furnace_id');
        $application_id = $request->input('application_id');
        $description = $request->input('description');
        
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/application/furnace/', $image_upload1);
			}
			
		$values = array('application_id'=>$application_id,'image_upload'=>$image_upload1,'description'=>$description);
		
		$insert_values = DB::table('application_furnace')
		                ->where('id','=',$furnace_id)
		                ->limit(1)
		                ->update($values);
		 return redirect()->route('product_application_furnace_Show', ['id' => $application_id]);
    }
    public function product_application_furnace_delete($id)
    {
        $furnace_id = $id;
        
        $delete_record = DB::table('application_furnace')
                        ->where('id','=',$furnace_id)
                        ->delete();
        return redirect()->back();
        
    }
}
