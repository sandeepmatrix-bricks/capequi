<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProductCategory extends Controller
{

    public function adminDashboard() 
    {
        
        return view('auth.admin-dashboard');
    }

    public function product_category_Show()
    {
        $product_category_list = DB::table('products_category')
            ->get();

        return view('admin.products-category.products_category_list', compact('product_category_list'));
    }
    public function product_category_add()
    {
        return view('admin.products-category.add-category');
    }
    public function product_category_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);


        $data = DB::table('products_category')->insert([
            'title' => $request->title,
        ]);

        if ($data) {
            return redirect()->route('product_category_Show')->with('status', 'Data inserted successfully');
        }
    }

    public function product_category_edit($id)
    {
        $data = DB::table('products_category')
            ->where('id', $id)
            ->first();
        return view('admin.products-category.edit-category', compact('data'));
    }

    public function product_category_update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
        ]);

        $existingRecord = DB::table('products_category')
            ->where('id', $id)
            ->first();


        if ($existingRecord) {
            $data = DB::table('products_category')->where('id', $id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('product_category_Show')->with('status', 'Data updated successfully');
        }
    }

    public function product_category_destory($id)
    {
        $existingRecord = DB::table('products_category')
            ->where('id', $id)
            ->first();

        if ($existingRecord) {
            DB::table('products_category')
                ->where('id', $id)
                ->delete();

            return redirect()->route('product_category_Show')->with('status', 'Data deleted successfully');
        }
    }
    public function product_category_action($userId)
    {
        $user = DB::table('products_category')
            ->where('id', $userId)
            ->first();

        if ($user) {
            // Toggle the status
            $newStatus = !$user->status;

            DB::table('products_category')
                ->where('id', $userId)
                ->update(['status' => $newStatus]);
        }

        return back();
    }


    //  --------------product-add------------------


    public function product_list($id)
    {
        $product_category_id = $id;

        $list_product = DB::table('products')
            ->where('product_category_id', $product_category_id)
            ->get();

        $fetch_category_details = DB::table('products_category')
            ->where('id', $product_category_id)
            ->first();

        return view('admin.products-category.list-product', compact('product_category_id', 'list_product', 'fetch_category_details'));
    }

    public function product_add($id)
    {
        $product_category_id = $id;

        return view('admin.products-category.add-product', compact('product_category_id'));
    }

    public function product_store(Request $request)
    {
        // $request->validate([
        //     'title' => 'required',
        //     'pdf' => 'required|mimes:pdf|max:5120',
        //     'description' => 'required',
        // ]);

        $pdf = '';
        if ($file = $request->file('pdf')) {
            $about_pdf_name = rand(100, 999);
            $ext = strtolower($file->getClientOriginalExtension());
            $about_pdf_full = $about_pdf_name . '.' . $ext;
            $upload = 'public/product/pdf/';
            $image_url = $upload . $about_pdf_full;
            $file->move($upload, $about_pdf_full);
            $pdf = $about_pdf_full;
        }

        $image = '';
        if ($file = $request->file('image')) {
           $about_image_name = rand(100,999);
           $ext = strtolower($file->getClientOriginalExtension());
           $about_image_full = $about_image_name . '.' . $ext;
           $upload = 'public/product/image/';
           $image_url = $upload . $about_image_full;
           $file->move($upload, $about_image_full);
           $image = $about_image_full;
           }

        $slug = strtolower(str_replace(' ', '-', $request->title));

    $existingSlug = DB::table('products')->where('slug', $slug)->exists();

    if ($existingSlug) {
        $suffix = 1;
        $newSlug = $slug . '-' . $suffix;

        while (DB::table('products')->where('slug', $newSlug)->exists()) {
            $suffix++;
            $newSlug = $slug . '-' . $suffix;
        }
        $slug = $newSlug;
    }

        DB::table('products')->insert([
            'product_category_id' => $request->product_category_id,
            'title' => $request->title,
            'description' => $request->description,
            'pdf' => $pdf,
            'image' => $image,
            'slug' => $slug,
        ]);
        return redirect()->route('product_list', ['id' => $request->product_category_id,]);
    }

    public function product_edit($id)
    {
        $product_category_id = $id;

        $data_edit = DB::table('products')
            ->where('id', $id)
            ->first();

        return view('admin.products-category.product-edit', compact('product_category_id', 'data_edit'));
    }

    public function product_update(Request $request, $id)
    {

        // $request->validate([
        //     'title' => 'required',
        //     'description' => 'required',
        // ]);

        $existingRecord = DB::table('products')
            ->where('id', $id)
            ->first();

        $pdf = '';
        if ($file = $request->file('pdf')) {
            $about_pdf_name = rand(100, 999);
            $ext = strtolower($file->getClientOriginalExtension());
            $about_pdf_full = $about_pdf_name . '.' . $ext;
            $upload = 'public/product/pdf/';
            $image_url = $upload . $about_pdf_full;
            $file->move($upload, $about_pdf_full);
            $pdf = $about_pdf_full;
        } else {
            $pdf = $existingRecord->pdf;
        }

        $image = '';
        if ($file = $request->file('image')) {
            $about_image_name = rand(100, 999);
            $ext = strtolower($file->getClientOriginalExtension());
            $about_image_full = $about_image_name . '.' . $ext;
            $upload = 'public/product/image/';
            $image_url = $upload . $about_image_full;
            $file->move($upload, $about_image_full);
            $image = $about_image_full;
        } else {
            $image = $existingRecord->image;
        }

        if ($existingRecord) {
            $data = DB::table('products')->where('id', $id)->update([
                'title' => $request->title,
                'pdf' => $pdf,
                'image' => $image,
                'description' => $request->description,
                'slug' => strtolower(str_replace(' ', '-', $request->title)),
            ]);

            return redirect()->route('product_list', ['id' => $existingRecord->product_category_id])->with('status', 'Data updated successfully');
        }
    }

    public function product_destory($id)
    {
        $product_category_id = $id;

        $delete_query   = DB::table('products')
            ->where('id', $product_category_id)
            ->delete();

        return redirect()->back();
    }
    public function product_action($id)
    {
        // Get the product by id
        $product = DB::table('products')
            ->where('id', $id)
            ->first();

        if ($product) {
            // Toggle the status
            $newStatus = !$product->status;

            // Update the status in the database
            DB::table('products')
                ->where('id', $id)
                ->update(['status' => $newStatus]);
        }

        return back();
    }
    public function product_category_priority_update(Request $request)
    {
        // dd($request);
        $category_id = $request->input('category_id');
        $priority = $request->input('priority');
        
        $values = array('priority'=>$priority);
        
        $update_value = DB::table('products_category')
                        ->where('id','=',$category_id)
                        ->limit(1)
                        ->update($values);
        return redirect()->back();
    }
}
