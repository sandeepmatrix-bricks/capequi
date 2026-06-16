<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductBrand extends Controller
{
    public function product_brands_Show()
    {
        $product_brands_list = DB::table('products_brands')
            ->get();

        return view('admin.products-brands.products_brands_list', compact('product_brands_list'));
    }
    public function product_brands_add()
    {
        return view('admin.products-brands.add-brands');
    }
   public function product_brands_store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'logo_img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
    ]);

    $title = $request->input('title');
    $description = $request->input('description');
    $logo_img_src = $request->file('logo_img_src');
    $slug = $request->input('slug');
    $short_description = $request->input('short_desc');
    $banner_image = $request->file('banner_image');

    // checkbox (default 0 if unchecked)
    $other_product = $request->has('other_product') ? 1 : 0;

    // Logo Upload
    if ($request->hasFile('logo_img_src')) {
        $uploaded_logo_img_src = Str::random(20) . '.' . $logo_img_src->getClientOriginalExtension();
        $logo_img_src->move(public_path('product_brands/image/logo'), $uploaded_logo_img_src);
    }

    // Banner Upload
    if ($request->hasFile('banner_image')) {
        $banner_image1 = Str::random(20) . '.' . $banner_image->getClientOriginalExtension();
        $banner_image->move(public_path('assets/frontend/images/breadcrumb'), $banner_image1);
    } else {
        $banner_image1 = null;
    }

    $values = [
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'logo_img_src' => $uploaded_logo_img_src,
        'short_desc' => $short_description,
        'banner_image' => $banner_image1,
        'other_product' => $other_product, // ✅ new checkbox value
    ];

    DB::table('products_brands')->insert($values);

    return redirect()->route('product_brands_Show');
}

    public function product_brands_edit($id)
    {
        $data_edit = DB::table('products_brands')
            ->where('id', $id)
            ->first();
        return view('admin.products-brands.edit-brands', compact('data_edit'));
    }

   public function product_brands_update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    $title = $request->input('title');
    $slug = $request->input('slug');
    $old_slug = $request->input('old_slug');
    $description = $request->input('description');
    $short_description = $request->input('short_desc');
    $logo_img_src = $request->file('logo_img_src');
    $old_logo_img_src = $request->input('old_logo_img_src');
    $banner_image = $request->file('banner_image');
    $old_banner_image = $request->input('old_banner_image');
    $broucher_upload = $request->file('broucher_upload');
    $old_broucher_upload = $request->input('old_broucher_upload');

    // checkbox (default 0 if unchecked)
    $other_product = $request->has('other_product') ? 1 : 0;

    // Slug
    $updated_slug = ($slug == $old_slug) ? $old_slug : $slug;

   // Logo
if ($request->input('delete_logo_img') == 1) {
    $uploaded_logo_img_src = null;
    // Optionally delete old file:
    if ($old_logo_img_src && file_exists(public_path('product_brands/image/logo/' . $old_logo_img_src))) {
        unlink(public_path('product_brands/image/logo/' . $old_logo_img_src));
    }
} elseif ($request->hasFile('logo_img_src')) {
    $uploaded_logo_img_src = Str::random(20) . '.' . $logo_img_src->getClientOriginalExtension();
    $logo_img_src->move(public_path('product_brands/image/logo'), $uploaded_logo_img_src);
} else {
    $uploaded_logo_img_src = $old_logo_img_src;
}


    // Banner
    if ($request->hasFile('banner_image')) {
        $uploaded_banner_image = Str::random(20) . '.' . $banner_image->getClientOriginalExtension();
        $banner_image->move(public_path('assets/frontend/images/breadcrumb'), $uploaded_banner_image);
    } else {
        $uploaded_banner_image = $old_banner_image;
    }

    // Brochure
    if ($request->hasFile('broucher_upload')) {
        $uploaded_broucher_upload = $broucher_upload->getClientOriginalName();
        $uploaded_broucher_upload = preg_replace('/\s+/', ' ', $uploaded_broucher_upload);
        $broucher_upload->move(public_path('product_brands/image/brochure'), $uploaded_broucher_upload);
    } else {
        $uploaded_broucher_upload = $old_broucher_upload;
    }

    $values = [
        'title' => $title,
        'slug' => $updated_slug,
        'description' => $description,
        'logo_img_src' => $uploaded_logo_img_src,
        'short_desc' => $short_description,
        'banner_image' => $uploaded_banner_image,
        'broucher_upload' => $uploaded_broucher_upload,
        'other_product' => $other_product, // ✅ new checkbox value
    ];

    DB::table('products_brands')
        ->where('id', '=', $id)
        ->update($values);

    return redirect()->route('product_brands_Show');
}

    public function product_brands_destory($id)
    {
        $existingRecord = DB::table('products_brands')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('products_brands')
                ->where('id', $id)
                ->delete();

            return redirect()->route('product_brands_Show')->with('status', 'Data deleted successfully');
        }
    }
    public function product_brands_action($userId)
    {
        $user = DB::table('products_brands')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = !$user->status;

            DB::table('products_brands')
                ->where('id', $userId)
                ->update(['status' => $newStatus]);
        }

        return back();
    }
    
    public function product_brands_solution_action_enable($userId)
    {
        $user = DB::table('products_brands')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = 1;

            DB::table('products_brands')
                ->where('id', $userId)
                ->update(['solution_status' => $newStatus]);
        }

        return back();
    }
    public function product_brands_solution_action_disable($userId)
    {
        $user = DB::table('products_brands')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = 2;

            DB::table('products_brands')
                ->where('id', $userId)
                ->update(['solution_status' => $newStatus]);
        }

        return back();
    }

    //  --------------brands-application------------------

    public function brands_application_add($id)
    {
        $product_brands_id = $id;

        $show_pannel = DB::table('products_brands')
            ->where('id', $product_brands_id)
            ->first();


        $list_application = DB::table('products_application')
            ->where('status', '1')
            ->get();

        $list_brands = DB::table('brands_application')
            ->Join('products_application', 'brands_application.brands_application_id', '=', 'products_application.id')
            ->where('brands_application.product_brands_id', $product_brands_id)
            ->select('brands_application.*', 'products_application.title')
            ->get();

        return view('admin.products-brands.brands_application', compact('product_brands_id', 'list_brands', 'show_pannel', 'list_application'));
    }
    public function brands_application_store(Request $request)
    {
        $request->validate([
            'brands_application_id' => 'required',
        ]);

        $data = DB::table('brands_application')->insert([
            'product_brands_id' => $request->product_brands_id,
            'brands_application_id' =>  $request->brands_application_id,
        ]);

        if ($data) {
            return redirect()->back();
            /*return redirect()->route('Product_index')->with('status', 'Data inserted successfully');*/
        }
    }
    public function brands_application_edit($id)
    {
        $brands_appli_edit = DB::table('brands_application')
            ->where('id', $id)
            ->first();

        $list_application = DB::table('products_application')
            ->where('status', '1')
            ->get();

        return view('admin.products-brands.edit-brands_application', compact('brands_appli_edit', 'list_application'));
    }

    public function brands_application_update(Request $request, $id)
    {

        $request->validate([
            'brands_application_id' => 'required',
        ]);

        $existingRecord = DB::table('brands_application')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('brands_application')->where('id', $id)->update([
                'brands_application_id' => $request->brands_application_id,
            ]);

            return redirect()->route('brands_application_add', ['id' => $existingRecord->product_brands_id]);
        }
    }

    public function brands_application_destory($id)
    {
        $existingRecord = DB::table('brands_application')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('brands_application')
                ->where('id', $id)
                ->delete();

            return back();
        }
    }
    public function brands_application_action($aap_brands_id)
    {

        $brands = DB::table('brands_application')
            ->where('id', $aap_brands_id)
            ->first();


        if ($brands) {
            $newStatus = !$brands->status;

            DB::table('brands_application')
                ->where('id', $aap_brands_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }


    //  --------------brands-category------------------

    public function brands_category_add($id)
    {
        $product_brands_id = $id;

        $show_pannel = DB::table('products_brands')
            ->where('id', $product_brands_id)
            ->first();


        $list_category = DB::table('products_category')
            ->where('status', '1')
            ->get();

        $fetch_category = DB::table('brands_category')
            ->Join('products_category', 'brands_category.brands_category_id', '=', 'products_category.id')
            ->where('brands_category.product_brands_id', $product_brands_id)
            ->select('brands_category.*', 'products_category.title')
            ->get();

        return view('admin.products-brands.brands_category', compact('product_brands_id', 'fetch_category', 'show_pannel', 'list_category'));
    }
    public function brands_category_store(Request $request)
    {
        $request->validate([
            'brands_category_id' => 'required',
        ]);

        $data = DB::table('brands_category')->insert([
            'product_brands_id' => $request->product_brands_id,
            'brands_category_id' =>  $request->brands_category_id,
        ]);

        if ($data) {
            return redirect()->back();
            /*return redirect()->route('Product_index')->with('status', 'Data inserted successfully');*/
        }
    }
    public function brands_category_edit($id)
    {
        $brands_cate_edit = DB::table('brands_category')
            ->where('id', $id)
            ->first();

        $list_category = DB::table('products_category')
            ->where('status', '1')
            ->get();

        return view('admin.products-brands.edit-brands_category', compact('brands_cate_edit', 'list_category'));
    }

    public function brands_category_update(Request $request, $id)
    {

        $request->validate([
            'brands_category_id' => 'required',
        ]);

        $existingRecord = DB::table('brands_category')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('brands_category')->where('id', $id)->update([
                'brands_category_id' => $request->brands_category_id,
            ]);

            return redirect()->route('brands_category_add', ['id' => $existingRecord->product_brands_id]);
        }
    }

    public function brands_category_destory($id)
    {
        $existingRecord = DB::table('brands_category')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('brands_category')
                ->where('id', $id)
                ->delete();

            return back();
        }
    }
    public function brands_category_action($aap_cate_id)
    {

        $cat = DB::table('brands_category')
            ->where('id', $aap_cate_id)
            ->first();


        if ($cat) {
            $newStatus = !$cat->status;

            DB::table('brands_category')
                ->where('id', $aap_cate_id)
                ->update(['status' => $newStatus]);
        }


        return back();
    }
    
    public function brands_properties_add($id)
    {
        $brand_id = $id;
        
        $fetch_brand = DB::table('products_brands')
                    ->where('id','=',$brand_id)
                    ->first();
        
        $fetch_all_brand_properties = DB::table('brand_properties')
                                    ->where('brand_id','=',$brand_id)
                                    ->get();
        
        return view('admin.products-brands.brand-properties',compact('fetch_brand','fetch_all_brand_properties'));
    }
    
    public function brands_properties_store(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $property_name = $request->input('property_name');
        
        $values = array('brand_id'=>$brand_id,'property_name'=>$property_name);
        
        $insert_property = DB::table('brand_properties')
                        ->insert($values);
        return redirect()->back();
    }
    public function brands_properties_edit($id)
    {
        $brand_property_id = $id;
        
        $fetch_property_name = DB::table('brand_properties')
                            ->where('id','=',$brand_property_id)
                            ->first();
        return view('admin.products-brands.brand-properties-edit',compact('fetch_property_name'));
    }
    
    public function brands_property_update(Request $request)
    {
        $property_id = $request->input('property_id');
        $brand_id = $request->input('brand_id');
        $property_name = $request->input('property_name');
        
        $values = array('property_name'=>$property_name);
        
        $update_values = DB::table('brand_properties')
                        ->where('id','=',$property_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->route('brands_properties_add', ['id' => $brand_id]); 
    }
    
    public function brands_properties_destory($id)
    {
        $property_id = $id;
        
        $delete_record = DB::table('brand_properties')
                        ->where('id','=',$property_id)
                        ->delete();
        return redirect()->back();
    }
    
    //brand advantages
    
    public function brands_advantages_add($id)
    {
        $brand_id = $id;
        
        $fetch_brand = DB::table('products_brands')
                    ->where('id','=',$brand_id)
                    ->first();
        
        $fetch_all_brand_advantages = DB::table('brand_advantages')
                                    ->where('brand_id','=',$brand_id)
                                    ->get();
        
        return view('admin.products-brands.brand-advantages',compact('fetch_brand','fetch_all_brand_advantages'));
    }
    
    public function brands_advantages_store(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $advantage_name = $request->input('advantage_name');
        
        $values = array('brand_id'=>$brand_id,'advantage_name'=>$advantage_name);
        
        $insert_property = DB::table('brand_advantages')
                        ->insert($values);
        return redirect()->back();
    }
    public function brands_advantages_edit($id)
    {
        $brand_advantage_id = $id;
        
        $fetch_advantage_name = DB::table('brand_advantages')
                            ->where('id','=',$brand_advantage_id)
                            ->first();
        return view('admin.products-brands.brand-advantage-edit',compact('fetch_advantage_name'));
    }
    
    public function brands_advantages_update(Request $request)
    {
        $advantage_id = $request->input('advantage_id');
        $brand_id = $request->input('brand_id');
        $advantage_name = $request->input('advantage_name');
        
        $values = array('advantage_name'=>$advantage_name);
        
        $update_values = DB::table('brand_advantages')
                        ->where('id','=',$advantage_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->route('brands_advantages_add', ['id' => $brand_id]); 
    }
    
    public function brands_advantages_destory($id)
    {
        $advantage_id = $id;
        
        $delete_record = DB::table('brand_advantages')
                        ->where('id','=',$advantage_id)
                        ->delete();
        return redirect()->back();
    }
    
    public function brands_accordians_add($id)
    {
        $brand_id = $id;
        
        $fetch_brand = DB::table('products_brands')
                    ->where('id','=',$brand_id)
                    ->first();
        
        $fetch_all_brand_accordians = DB::table('brand_accordians')
                                    ->where('brand_id','=',$brand_id)
                                    ->get();
        
        return view('admin.products-brands.brand-accordians',compact('fetch_brand','fetch_all_brand_accordians'));
    }
    public function brands_accordians_store(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_name = $request->input('accordian_name');
        $layout = $request->input('layout');
        
        $values = array('brand_id'=>$brand_id,'accordian_name'=>$accordian_name,'layout'=>$layout);
        
        $insert_property = DB::table('brand_accordians')
                        ->insert($values);
        return redirect()->back();
    }
    public function brands_accordians_update_show($id)
    {
        $accordian_id = $id;
        
        $fetch_accordian_layout = DB::table('brand_accordians')
                                ->where('id','=',$accordian_id)
                                ->first();
        if($fetch_accordian_layout->layout == 1)
        {
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            return view('admin.products-brands.brand-accordians-update1',compact('fetch_accordian_layout','fetch_acc_details'));
            
        }else if($fetch_accordian_layout->layout == 2)
        {
             $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            
            return view('admin.products-brands.brand-accordians-update2',compact('fetch_accordian_layout','fetch_acc_details'));
            
        }else if($fetch_accordian_layout->layout == 3)
        {
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            return view('admin.products-brands.brand-accordians-update3',compact('fetch_accordian_layout','fetch_acc_details'));
           
        }else if($fetch_accordian_layout->layout == 4)
        {
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
           return view('admin.products-brands.brand-accordians-update4',compact('fetch_accordian_layout','fetch_acc_details'));
           
        }else if($fetch_accordian_layout->layout == 5)
        {
            
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            return view('admin.products-brands.brand-accordians-update5',compact('fetch_accordian_layout','fetch_acc_details'));
            
        }else if($fetch_accordian_layout->layout == 6)
        {
            
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            return view('admin.products-brands.brand-accordians-update6',compact('fetch_accordian_layout','fetch_acc_details'));
            
        }else if($fetch_accordian_layout->layout == 7)
        {
            
            $fetch_acc_details = DB::table('accordian_details')
                                ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                                ->where('accordian_id','=',$accordian_id)
                                ->where('layout','=',$fetch_accordian_layout->layout)
                                ->first();
            return view('admin.products-brands.brand-accordians-update7',compact('fetch_accordian_layout','fetch_acc_details'));
            
        }else{
            return view('admin.products-brands.brand-accordians-update',compact('fetch_accordian_layout'));
        }
        
    }
    public function brands_accordians_update1(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        $full_content_desc = $request->input('full_content_desc');
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 1;
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        //	Image
        // if ($request->hasFile('sec2_image')) {
        //     $sec2_image_upload = Str::random(20) . '.' . $sec2_image->getClientOriginalExtension();
        //     $sec2_image->move(public_path('product_brands/image/accordians'), $sec2_image_upload);
        // } else {
        //     $sec2_image_upload = $old_sec2_image;
        // }
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,'full_content_desc'=>$full_content_desc,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        $values1 = array('accordian_name'=>$accordian_title);
        $exist = DB::table('accordian_details')
                ->where('layout','=',1)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
                                    
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
        }
        
        
       
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
        
    }
    
    public function brands_accordians_update2(Request $request)
    {
        
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $main_desc = $request->input('main_desc');
        
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 2;
        
        
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'main_desc'=>$main_desc,'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        $values1 = array('accordian_name'=>$accordian_title);
        //print_r($values);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',2)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
    }
    
    public function brands_accordians_update3(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 3;
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        $values1 = array('accordian_name'=>$accordian_title);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',3)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
    }
    public function brands_accordians_update4(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 4;
        
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        $values1 = array('accordian_name'=>$accordian_title);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',4)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
    }
    public function brands_accordians_update5(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 5;
        
        
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        $values1 = array('accordian_name'=>$accordian_title);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',5)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            
            // $update_values = DB::table('accordian_details')
            //             ->where('brand_id','=',$brand_id)
            //             ->where('accordian_id','=',$accordian_id)
            //             ->limit(1)
            //             ->update($values);
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]); 
    }
    public function brands_accordians_update_edit_show($id)
    {
        $fetch_accrodin_details_get = DB::table('accordian_details')
                                    ->where('id','=',$id)
                                    ->first();
        return view('admin.products-brands.brand-accordians-update5-edit',compact('fetch_accrodin_details_get'));
    }
    public function brands_accordians_update_edit_show_update(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_details_id = $request->input('accordian_details_id');
        
        $sec1_desc = $request->input('sec1_desc');
        
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 5;
        
        
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        
        
        $exist = DB::table('accordian_details')
                ->where('id','=',$accordian_details_id)
                ->limit(1)
                ->update($values);
        
        
        
        return redirect()->back();
    }
    
    public function brands_accordians_update6(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        $sec2_image2 = $request->file('sec2_image2');
        $old_sec2_image2 = $request->input('old_sec2_image2');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 6;
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('sec2_image2') == ''){
			
				$sec2_image_upload2 = $old_sec2_image2;
				
			}else{
				$timestamp = time();
			$sec2_image_upload2 = $timestamp.'-'.str_replace(' ','-',$request->sec2_image2->getClientOriginalName());

			$request->sec2_image2->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload2);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec2_image'=>$sec2_image_upload,'sec2_image2'=>$sec2_image_upload2,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout);
        
        $values1 = array('accordian_name'=>$accordian_title);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',6)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
            
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
    }
    public function brands_accordians_update7(Request $request)
    {
        $brand_id = $request->input('brand_id');
        $accordian_id = $request->input('accordian_id');
        $accordian_title = $request->input('accordian_title');
        
        $sec1_desc = $request->input('sec1_desc');
        $sec1_desc1 = $request->input('sec1_desc1');
        $sec1_desc2 = $request->input('sec1_desc2');
        $main_sec_desc = $request->input('main_sec_desc');
        
        $sec2_image = $request->file('sec2_image');
        $old_sec2_image = $request->input('old_sec2_image');
        
        $sec2_image2 = $request->file('sec2_image2');
        $old_sec2_image2 = $request->input('old_sec2_image2');
        
        $sec2_image3 = $request->file('sec2_image3');
        $old_sec2_image3 = $request->input('old_sec2_image3');
        
        $main_sec_image = $request->file('main_sec_image');
        $old_main_sec_image = $request->file('old_main_sec_image');
        
        $broucher_upload = $request->file('broucher_upload');
        $old_broucher_upload = $request->input('old_broucher_upload');
        
        $spec_upload = $request->file('spec_upload');
        $old_spec_upload = $request->input('old_spec_upload');
        
        $layout = 7;
        
        if($request->hasFile('sec2_image') == ''){
			
				$sec2_image_upload = $old_sec2_image;
				
			}else{
				$timestamp = time();
			$sec2_image_upload = $timestamp.'-'.str_replace(' ','-',$request->sec2_image->getClientOriginalName());

			$request->sec2_image->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload);
			}
		
		if($request->hasFile('sec2_image2') == ''){
			
				$sec2_image_upload2 = $old_sec2_image2;
				
			}else{
				$timestamp = time();
			$sec2_image_upload2 = $timestamp.'-'.str_replace(' ','-',$request->sec2_image2->getClientOriginalName());

			$request->sec2_image2->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload2);
			}
		if($request->hasFile('sec2_image3') == ''){
			
				$sec2_image_upload3 = $old_sec2_image3;
				
			}else{
				$timestamp = time();
			$sec2_image_upload3 = $timestamp.'-'.str_replace(' ','-',$request->sec2_image3->getClientOriginalName());

			$request->sec2_image3->move(public_path().'/product_brands/image/accordians/', $sec2_image_upload2);
			}
			
		if($request->hasFile('main_sec_image') == ''){
			
				$main_sec_image_upload = $old_main_sec_image;
				
			}else{
				$timestamp = time();
			$main_sec_image_upload = $timestamp.'-'.str_replace(' ','-',$request->main_sec_image->getClientOriginalName());

			$request->main_sec_image->move(public_path().'/product_brands/image/accordians/', $main_sec_image_upload);
			}
		
		if($request->hasFile('broucher_upload') == ''){
			
				$broucher_file_upload = $old_broucher_upload;
				
			}else{
				$timestamp = time();
			$broucher_file_upload = $timestamp.'-'.str_replace(' ','-',$request->broucher_upload->getClientOriginalName());

			$request->broucher_upload->move(public_path().'/product_brands/image/accordians/files/', $broucher_file_upload);
			}
		
		if($request->hasFile('spec_upload') == ''){
			
				$spec_file_upload = $old_spec_upload;
				
			}else{
				$timestamp = time();
			$spec_file_upload = $timestamp.'-'.str_replace(' ','-',$request->spec_upload->getClientOriginalName());

			$request->spec_upload->move(public_path().'/product_brands/image/accordians/files/', $spec_file_upload);
			}
		
        
        $values = array('brand_id'=>$brand_id,'accordian_id'=>$accordian_id,'sec1_desc'=>$sec1_desc,'sec1_desc1'=>$sec1_desc1,'sec1_desc2'=>$sec1_desc2,
        'sec2_image'=>$sec2_image_upload,'sec2_image2'=>$sec2_image_upload2,'sec2_image3'=>$sec2_image_upload3,
        'broucher_upload'=>$broucher_file_upload,'spec_upload'=>$spec_file_upload,'layout'=>$layout,'main_sec_desc'=>$main_sec_desc,'main_sec_image'=>$main_sec_image_upload);
        
        $values1 = array('accordian_name'=>$accordian_title);
        
        $exist = DB::table('accordian_details')
                ->where('layout','=',7)
                ->where('brand_id','=',$brand_id)
                ->where('accordian_id','=',$accordian_id)
                ->exists();
        if($exist)
        {
            $update_values = DB::table('accordian_details')
                        ->where('brand_id','=',$brand_id)
                        ->where('accordian_id','=',$accordian_id)
                        ->limit(1)
                        ->update($values);
            $update_accordian_title = DB::table('brand_accordians')
                                    ->where('id','=',$accordian_id)
                                    ->limit(1)
                                    ->update($values1);
        }else{
            $insert_values = DB::table('accordian_details')
                        ->insert($values);
            
        }
        
        
        return redirect()->route('brands_accordians_add', ['id' => $brand_id]);
    }
    
    public function brands_accordian_destory($id)
    {
        $accordian_id = $id;
        
        $delete_record = DB::table('brand_accordians')
                        ->where('id','=',$accordian_id)
                        ->delete();
        return redirect()->back();
    }
    public function brands_accordians_layout_update(Request $request)
    {
        $layout_name = $request->input('layout_name');
        $accordian_id = $request->input('accordian_id');
        
        $values = array('layout'=>$layout_name);
        
        $update_value = DB::table('brand_accordians')
                    ->where('id','=',$accordian_id)
                    ->limit(1)
                    ->update($values);
        return redirect()->back();
                
    }
    public function sustainability_admin_show()
    {
        $fetch_sustainability = DB::table('sustainability')
                                ->where('id','=',1)
                                ->first();
        return view('admin.sustainability-show',compact('fetch_sustainability'));
    }
    public function sustainability_admin_update(Request $request)
    {
        $description1 = $request->input('description1');
        $description2 = $request->input('description2');
        
        $image_upload1 = $request->file('image_upload1');
        $old_image_upload1 = $request->input('old_image_upload1');
        
        $image_upload2 = $request->file('image_upload2');
        $old_image_upload2 = $request->input('old_image_upload2');
        
        if($request->hasFile('image_upload1') == ''){
			
				$image1_upload = $old_image_upload1;
				
			}else{
				$timestamp = time();
			$image1_upload = $timestamp.'-'.str_replace(' ','-',$request->image_upload1->getClientOriginalName());

			$request->image_upload1->move(public_path().'/assets/frontend/images/sustaibility/', $image1_upload);
			}
		if($request->hasFile('image_upload2') == ''){
			
				$image2_upload = $old_image_upload2;
				
			}else{
				$timestamp = time();
			$image2_upload = $timestamp.'-'.str_replace(' ','-',$request->image_upload2->getClientOriginalName());

			$request->image_upload2->move(public_path().'/assets/frontend/images/sustaibility/', $image2_upload);
			}
		
		$values= array('image_upload1'=>$image1_upload,'description1'=>$description1,'image_upload2'=>$image2_upload,'description2'=>$description2);
		
		$update_value= DB::table('sustainability')
		            ->where('id','=',1)
		            ->update($values);
		return redirect()->back();
    }
    public function product_brands_brochure_remove($id)
    {
        $brand_id = $id;
        
        $broucher_upload = '';
        
        $values = array('broucher_upload'=>$broucher_upload);
        
        $update_data = DB::table('products_brands')
                    ->where('id','=',$brand_id)
                    ->limit(1)
                    ->update($values);
        return redirect()->back();
    }
    public function product_brands_accordian_brochure_remove($id)
    {
        
        $accordian_id = $id;
        $broucher_upload = '';
        
        $values = array('broucher_upload'=>$broucher_upload);
        $update_data = DB::table('accordian_details')
                    ->where('id','=',$accordian_id)
                    ->limit(1)
                    ->update($values);
        return redirect()->back();
        
    }
    public function product_brands_accordian_spacsheet_remove($id)
    {
        $accordian_id = $id;
        $spec_upload = '';
        
        $values = array('spec_upload'=>$spec_upload);
        $update_data = DB::table('accordian_details')
                    ->where('id','=',$accordian_id)
                    ->limit(1)
                    ->update($values);
        return redirect()->back();
    }
}
