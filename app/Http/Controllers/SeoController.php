<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SeoController extends Controller
{
    public function list_seo_tags()
    {
        $list_seo_tags	= DB::table('seo')
					    ->get();

		return view('admin.seo.list-seo-tags',compact('list_seo_tags'));
    }
    public function show_add_seo_tags()
	{
		return view('admin.seo.add-seo-tags');
	}
    public function add_seo_tags(Request $request)
    {
        $page_name = $request->input('page_name');
        $page_url = $request->input('page_url');
		$meta_title = $request->input('meta_title');
		$meta_description = $request->input('meta_description');
		$meta_keywords = $request->input('meta_keywords');
		$meta_author = $request->input('meta_author');
		$canonical_tag = $request->input('canonical_tag');
		$hreflang_tag = $request->input('hreflang_tag');
		$og_tags = $request->input('og_tags');

		$values=array('page_name'=>$page_name, 'page_url'=>$page_url, 'meta_title'=>$meta_title, 'meta_description'=>$meta_description, 'meta_keywords'=>$meta_keywords, 'meta_author'=>$meta_author, 'canonical_tag'=>$canonical_tag, 'hreflang_tag'=>$hreflang_tag,'og_tags'=>$og_tags);

        $insert_query 	= DB::table('seo')
						->insert($values);

		return redirect()->route('admin.list_seo_tags');
    }
    public function view_seo_tags_details($id)
	{
		$tag_id = $id;
		
		$fetch_seo_tag_details 	= DB::table('seo')
								->where('id','=',$tag_id)
								->first();
		
		return view('admin.seo.edit-seo-tags',compact('fetch_seo_tag_details'));
	}
    public function edit_seo_tags(Request $request)
    {
        $tag_id = $request->input('tag_id');
		$page_name = $request->input('page_name');
        $page_url = $request->input('page_url');
		$meta_title = $request->input('meta_title');
		$meta_description = $request->input('meta_description');
		$meta_keywords = $request->input('meta_keywords');
		$meta_author = $request->input('meta_author');
		$canonical_tag = $request->input('canonical_tag');
		$hreflang_tag = $request->input('hreflang_tag');
		$og_tags = $request->input('og_tags');

		$values=array('page_name'=>$page_name, 'page_url'=>$page_url, 'meta_title'=>$meta_title, 'meta_description'=>$meta_description, 'meta_keywords'=>$meta_keywords, 'meta_author'=>$meta_author, 'canonical_tag'=>$canonical_tag, 'hreflang_tag'=>$hreflang_tag, 'og_tags'=>$og_tags);

        $update_query 	= DB::table('seo')
						->where('id', '=', $tag_id)
						->update($values);

		return redirect()->route('admin.list_seo_tags');
    }

	public function delete_seo_tags($id)
    {
		$tag_id = $id;

        $delete_seo_tag	= DB::table('seo')
						->where('id', '=', $tag_id)
						->delete();

		return redirect()->back();
    }
    public function deactivate_seo_tags($id)
    {
		$tag_id = $id;

        $update_query	= DB::table('seo')
						->where('id', '=', $tag_id)
						->update(array('status'=>'0'));

		return redirect()->back();
    }
    
    public function activate_seo_tags($id)
    {
		$tag_id = $id;

        $update_query	= DB::table('seo')
						->where('id', '=', $tag_id)
						->update(array('status'=>'1'));

		return redirect()->back();
    }
    public function job_opening_show()
    {
        $job_openings_fetch = DB::table('job_openings')
                            ->get();
        return view('admin.careers.job-openings',compact('job_openings_fetch'));
    }
    public function job_opening_add_new_show()
    {
        return view('admin.careers.add-job-opening');
    }
    public function submit_job_position(Request $request)
    {
        $position_name = $request->input('position_name');
        
        $values = array('position_name'=>$position_name);
        
        $insert_values = DB::table('job_openings')
                        ->insert($values);
        return redirect()->route('admin.job_opening_show');
    }
    public function job_position_activate($id)
    {
        $position_id = $id;
        $status = 1;
        
        $values = array('status'=>$status);
        
        $update_status = DB::table('job_openings')
                        ->where('id','=',$position_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->back();
    }
    public function job_position_deactivate($id)
    {
       $position_id = $id;
        $status = 2;
        
        $values = array('status'=>$status);
        
        $update_status = DB::table('job_openings')
                        ->where('id','=',$position_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->back();
    }
    public function job_position_delete($id)
    {
       $position_id = $id;
        
        $update_status = DB::table('job_openings')
                        ->where('id','=',$position_id)
                        
                        ->delete();
        return redirect()->back(); 
    }
    public function grow_with_us()
    {
        $fetch_description = DB::table('grow_with_us')
                            ->where('id','=',1)
                            ->first();
        return view('admin.careers.grow-with-us',compact('fetch_description'));
    }
    public function grow_with_us_update(Request $request)
    {
        $grow_description = $request->input('grow_with_description');
        $grow_with_title = $request->input('grow_with_title');
        
        
        $values = array('description'=>$grow_description,'grow_with_title'=>$grow_with_title);
        
        $update_value = DB::table('grow_with_us')
                    ->where('id','=',1)
                    ->limit(1)
                    ->update($values);
        return redirect()->back();
        
        
    }
    public function grow_with_us_images_show()
    {
        $fetch_all_images = DB::table('grow_with_us_images')
                            ->get();
        return view('admin.careers.grow-with-us-images',compact('fetch_all_images'));
    }
    public function grow_with_us_images_update_show($id)
    {
        $fetch_all_images = DB::table('grow_with_us_images')
                            ->get();
        $fetch_specific_image = DB::table('grow_with_us_images')
                                ->where('id','=',$id)
                                ->first();
        return view('admin.careers.grow-with-images-update',compact('fetch_all_images','fetch_specific_image')); 
    }
    public function grow_with_us_images_update(Request $request)
    {
        
        $image_id = $request->input('image_id');
        $img_src = $request->file('image_upload');
        $old_img_src = $request->input('old_image_upload');

       

        //	Image
        if ($request->hasFile('image_upload')) {
            $uploaded_img_src = Str::random(20) . '.' . $img_src->getClientOriginalExtension();
            $img_src->move(public_path('careers/images/'), $uploaded_img_src);
        } else {
            $uploaded_img_src = $old_img_src;
        }

        $values = array(
            'image_upload' => $uploaded_img_src,
        );

        $update_query   = DB::table('grow_with_us_images')
            ->where('id', '=', $image_id)
            ->update($values);

            return redirect()->route('admin.grow_with_us_images_show');
    }
    public function life_at_capequi_show()
    {
        $fetch_life_at_capequi = DB::table('life_at_capequi')
                                ->get();
        return view('admin.careers.life-at-capequi',compact('fetch_life_at_capequi'));
    }
    public function life_at_capequi_insert(Request $request)
    {
        $title = $request->input('title');
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/public/careers/images/', $image_upload1);
			}
			
		$values = array('title'=>$title,'image_upload'=>$image_upload1);
		
		
		$insert_values = DB::table('life_at_capequi')
		                ->insert($values);
		return redirect()->back();
    }
    public function image_gallery_show()
    {
        $fetch_all_images = DB::table('image_gallery')
                        ->get();
        return view('admin.products-brands.image-gallery',compact('fetch_all_images'));
    }
    public function image_gallery_insert(Request $request)
    {
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload1 = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/images/', $image_upload1);
			}
	    $values = array('image_upload'=>$image_upload1);
	    
	    $insert_values = DB::table('image_gallery')
	                    ->insert($values);
	   return redirect()->back();
    }
    public function life_at_capequi_delete($id)
    {
        
    }
    public function solutions_admin_show()
    {
        $solution_details = DB::table('solution_details')
                        ->where('id','=',1)
                        ->first();
        return view('admin.solution-show',compact('solution_details'));
    }
    public function solutions_admin_show_update(Request $request)
    {
        $solution_title = $request->input('solution_title');
        $short_description = $request->input('short_description');
        $description = $request->input('description');
        
        $values = array('solution_title'=>$solution_title,'description'=>$description,'short_desc'=>$short_description);
        
        $update_values = DB::table('solution_details')
                        ->where('id','=',1)
                        ->update($values);
        return redirect()->back();
    }
    public function about_us_details_show()
    {
        $fetch_about_us_details = DB::table('about_us_details')
                                ->where('id','=',1)
                                ->first();
        return view('admin.about-us-details',compact('fetch_about_us_details'));
    }
    public function about_us_details_update(Request $request)
    {
        
        $title = $request->input('about_us_title');
        $description = $request->input('description');
        
        $count_title1 = $request->input('count_title1');
        $count_title2 = $request->input('count_title2');
        $count_title3 = $request->input('count_title3');
        $count_title4 = $request->input('count_title4');
        $count_description1 = $request->input('count_description1');
        $count_description2 = $request->input('count_description2');
        $count_description3 = $request->input('count_description3');
        $count_description4 = $request->input('count_description4');
        $main_description = $request->input('main_description');
        
        $values = array('title'=>$title,'description'=>$description,'count_title1'=>$count_title1,'count_title2'=>$count_title2,
        'count_title3'=>$count_title3,'count_title4'=>$count_title4,'count_description1'=>$count_description1,'count_description2'=>$count_description2,
        'count_description3'=>$count_description3,'count_description4'=>$count_description4,'main_description'=>$main_description);
        
        
        $update_values = DB::table('about_us_details')
                        ->where('id','=',1)
                        ->update($values);
        return redirect()->back();
    }
    public function about_us_portfolio_show()
    {
        $fetch_about_us_details = DB::table('about_us_portfolio')
                                ->where('id','=',1)
                                ->first();
        return view('admin.about-portfolio',compact('fetch_about_us_details'));
    }
    public function about_us_portfolio_update(Request $request)
    {
        $description = $request->input('description');
        $image1_upload = $request->file('image1_upload');
        $old_image1_upload = $request->input('old_image1_upload');
        
        $image2_upload = $request->file('image2_upload');
        $old_image2_upload = $request->input('old_image2_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image1_upload') == ''){
			
				$image_upload1 = $old_image1_upload;
				
			}else{
				$timestamp = time();
			$image_upload1 = $timestamp.'-'.str_replace(' ','-',$request->image1_upload->getClientOriginalName());

			$request->image1_upload->move(public_path().'/about-us/images/', $image_upload1);
			}
		if($request->hasFile('image2_upload') == ''){
			
				$image_upload2 = $old_image1_upload;
				
			}else{
				$timestamp = time();
			$image_upload2 = $timestamp.'-'.str_replace(' ','-',$request->image2_upload->getClientOriginalName());

			$request->image2_upload->move(public_path().'/about-us/images/', $image_upload2);
			}
			
		$values = array('image1_upload'=>$image_upload1,'image2_upload'=>$image_upload2,'description'=>$description);
		
		$update_values = DB::table('about_us_portfolio')
		                ->where('id','=',1)
		                ->update($values);
		return redirect()->back();
    }
    public function about_us_our_team_show()
    {
        $fetch_our_team = DB::table('our_team')
                        ->get();
        return view('admin.our-team-show',compact('fetch_our_team'));
    }
    public function about_us_our_team_insert(Request $request)
    {
        $full_name = $request->input('full_name');
        $designation = $request->input('designation');
        
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/about-us/our-team/', $image_upload);
			}
		
		$values = array('full_name'=>$full_name,'image_upload'=>$image_upload,'designation'=>$designation);
		
		$insert_values = DB::table('our_team')
		                ->insert($values);
		 return redirect()->back();
    }
    public function about_us_our_team_edit_show($id)
    {
        $fetch_our_team_details = DB::table('our_team')
                                ->where('id','=',$id)
                                ->first();
        return view('admin.our-team-edit',compact('fetch_our_team_details'));
    }
    public function about_us_our_team_update(Request $request)
    {
        $team_id = $request->input('team_id');
        $full_name = $request->input('full_name');
        $designation = $request->input('designation');
        
        $image_upload = $request->file('image_upload');
        $old_image_upload = $request->input('old_image_upload');
        
        //$layout = 5;
        
        
        
        if($request->hasFile('image_upload') == ''){
			
				$image_upload = $old_image_upload;
				
			}else{
				$timestamp = time();
			$image_upload = $timestamp.'-'.str_replace(' ','-',$request->image_upload->getClientOriginalName());

			$request->image_upload->move(public_path().'/about-us/our-team/', $image_upload);
			}
		
		$values = array('full_name'=>$full_name,'image_upload'=>$image_upload,'designation'=>$designation);
		
		$insert_values = DB::table('our_team')
		                ->where('id','=',$team_id)
		                ->update($values);
		return redirect()->route('admin.about_us_our_team_show');
    }
    public function about_us_our_team_destory($id)
    {
        $delete_record = DB::table('our_team')
                        ->where('id','=',$id)
                        ->delete();
        return redirect()->back();
    }
    public function admin_contact_us_show()
    {
        $fetch_contact_details = DB::table('contact_details')
                                ->where('id','=',1)
                                ->first();
        return view('admin.contact-us-show',compact('fetch_contact_details'));
    }
    public function admin_contact_us_update(Request $request)
    {
        $address = $request->input('address');
        $map_url = $request->input('map_url');
        $contact_email = $request->input('contact_email');
        $contact_phone = $request->input('contact_phone');
        
        $image1_upload = $request->file('image1_upload');
        $old_image1_upload = $request->input('old_image1_upload');
        
        $image2_upload = $request->file('image2_upload');
        $old_image2_upload = $request->input('old_image2_upload');
        
        //$layout = 5;
        
        //echo $contact_phone;exit;
        
        if($request->hasFile('image1_upload') == ''){
			
				$image_upload11 = $old_image1_upload;
				
			}else{
				$timestamp = time();
			$image_upload11 = $timestamp.'-'.str_replace(' ','-',$request->image1_upload->getClientOriginalName());

			$request->image1_upload->move(public_path().'/about-us/', $image_upload11);
			}
		if($request->hasFile('image2_upload') == ''){
			
				$image_upload22 = $old_image2_upload;
				
			}else{
				$timestamp = time();
			$image_upload22 = $timestamp.'-'.str_replace(' ','-',$request->image2_upload->getClientOriginalName());

			$request->image2_upload->move(public_path().'/about-us/', $image_upload22);
			}
		$values = array('address'=>$address,'map_url'=>$map_url,'contact_email'=>$contact_email,
		'image1_upload'=>$image_upload11,'image2_upload'=>$image_upload22);
		
		//print_r($values);exit;
		
		$insert_values = DB::table('contact_details')
		                ->where('id','=',1)
		                ->update($values);
		return redirect()->back(); 
    }
    public function footer_content_show()
    {
        $fetch_footer_content = DB::table('footer_content')
                            ->where('id','=',1)
                            ->first();
        return view('admin.footer-content-show',compact('fetch_footer_content'));
    }
    public function footer_content__updateshow(Request $request)
    {
        $description = $request->input('description');
        $linkedin_url = $request->input('linkedin_url');
        $facebook_url = $request->input('facebook_url');
        $instagram_url = $request->input('instagram_url');
        $twitter_url = $request->input('twitter_url');
        $whatsapp_url = $request->input('whatsapp_url');
        
        $values = array('description'=>$description,'linkedin_url'=>$linkedin_url,'facebook_url'=>$facebook_url,'instagram_url'=>$instagram_url,
        'twitter_url'=>$twitter_url,'whatsapp_url'=>$whatsapp_url);
        
        $update_value = DB::table('footer_content')
                    ->where('id','=',1)
                    ->update($values);
        return redirect()->back();
    }
    public function admin_contact_us_submission_list_show()
    {
        $fetch_all_submissions = DB::table('contact_us_submission')
                                ->get();
        return view('admin.contact-us-submission-list',compact('fetch_all_submissions'));
    }
    
}
