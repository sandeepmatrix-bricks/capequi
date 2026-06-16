<?php

use App\Http\Controllers\AbouthomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\Banner;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\frontend\frontendController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ProductApplication;
use App\Http\Controllers\ProductBrand;
use App\Http\Controllers\ProductCategory;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear', function() {
 
  Artisan::call('cache:clear');
  Artisan::call('config:clear');
  Artisan::call('config:cache');
  Artisan::call('view:clear');
 
  return "Cleared!";
 
});


Route::get('/', [HomeController::class, 'homeShow'])->name('homeShow');

Route::fallback(function () {
    abort(404); // triggers 404 page
});

Route::get('/esg', [HomeController::class, 'esg_show'])->name('esg_show');

Route::get('/aboutus', [HomeController::class, 'about_us_show'])->name('about_us_show');
Route::get('/contact-us', [HomeController::class, 'contact_us_show'])->name('contact_us_show');
Route::get('/career', [HomeController::class, 'career_show'])->name('career_show');
// Route::get('/brand/{slug?}', [HomeController::class, 'brand_details_show'])->name('brand_details_show');
// Normal brand (status = 1)
Route::get('/brand/{slug?}', [HomeController::class, 'brand_details_show'])->name('brand_details_show');

// Others products (status = 2) but same controller/view
Route::get('/other-products/{slug?}', [HomeController::class, 'brand_details_show'])->name('others_product_show');

Route::get('/news-and-events', [HomeController::class, 'news_events_show'])->name('news_events_show');
Route::get('/solutions', [HomeController::class, 'solutions_show'])->name('solutions_show');
Route::get('/sustainability', [HomeController::class, 'sustainability_show'])->name('sustainability_show');

Route::get('/search-result', [HomeController::class, 'search_result_show'])->name('search_result_show');

Route::get('/news-and-events/details/{slug?}', [HomeController::class, 'news_events_details_show'])->name('news_events_details_show');

Route::get('/application/{slug?}', [HomeController::class, 'application_details_show'])->name('application_details_show');

Route::post('/contact-us-submit', [HomeController::class, 'contact_us_show_submit'])->name('contact_us_show_submit');

Route::get('/thank-you', [HomeController::class, 'thank_you_show'])->name('thank_you_show');

Route::post('/send-otp', [HomeController::class, 'send_otp'])->name('send_otp');
Route::post('/verify-otp', [HomeController::class, 'otp_verify'])->name('otp_verify');

Route::post('/get-in-touch-submit', [HomeController::class, 'get_in_touch_submit'])->name('get_in_touch_submit');

Route::post('/career-application-submit', [HomeController::class, 'career_application_submit'])->name('career_application_submit');

Route::post('/news-letter-submit', [HomeController::class, 'news_letter_submit'])->name('news_letter_submit');

Route::get('/privacy-policy', [HomeController::class, 'privacy_policy_show'])->name('privacy_policy_show');

Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {

    // admin
    Route::get('/admin-dashboard', [ProductCategory::class, 'adminDashboard'])->name('admin_dashboard');

    // product-category
    Route::get('/product-category', [ProductCategory::class, 'product_category_Show'])->name('product_category_Show');
    Route::get('/product-category-add', [ProductCategory::class, 'product_category_add'])->name('product_category_add');
    Route::post('/product-category-store', [ProductCategory::class, 'product_category_store'])->name('product_category_store');
    Route::get('/product-category-edit/{id}', [ProductCategory::class, 'product_category_edit'])->name('product_category_edit');
    Route::put('/product-category-update/{id}', [ProductCategory::class, 'product_category_update'])->name('product_category_update');
    Route::get('/product-category-destory/{id}', [ProductCategory::class, 'product_category_destory'])->name('product_category_destory');
    Route::post('/product-category-action/{id}', [ProductCategory::class, 'product_category_action'])->name('product_category_action');
    
    
    Route::post('/product-category-priority-update', [ProductCategory::class, 'product_category_priority_update'])->name('product_category_priority_update');

    //    add-products
    Route::get('/product-list/{id}', [ProductCategory::class, 'product_list'])->name('product_list');
    Route::get('/product-add/{id}', [ProductCategory::class, 'product_add'])->name('product_add');
    Route::post('/product-store/{id}', [ProductCategory::class, 'product_store'])->name('product_store');
    Route::get('/product-edit/{id}', [ProductCategory::class, 'product_edit'])->name('product_edit');
    Route::put('/product-update/{id}', [ProductCategory::class, 'product_update'])->name('product_update');
    Route::get('/product-destory/{id}', [ProductCategory::class, 'product_destory'])->name('product_destory');
    Route::post('/product-action/{id}', [ProductCategory::class, 'product_action'])->name('product_action');

    // product-application
    Route::get('/product-application', [ProductApplication::class, 'product_application_Show'])->name('product_application_Show');
    Route::get('/product-application-add', [ProductApplication::class, 'product_application_add'])->name('product_application_add');
    Route::post('/product-application-store', [ProductApplication::class, 'product_application_store'])->name('product_application_store');
    Route::get('/product-application-edit/{id}', [ProductApplication::class, 'product_application_edit'])->name('product_application_edit');
    Route::put('/product-application-update/{id}', [ProductApplication::class, 'product_application_update'])->name('product_application_update');
    Route::get('/product-application-destory/{id}', [ProductApplication::class, 'product_application_destory'])->name('product_application_destory');
    Route::post('/product-application-action/{id}', [ProductApplication::class, 'product_application_action'])->name('product_application_action');
    Route::post('/product-application-home-action/{id}', [ProductApplication::class, 'product_application_home_action'])->name('product_application_home_action');

    Route::get('/product-application-furnace/{id?}', [ProductApplication::class, 'product_application_furnace_Show'])->name('product_application_furnace_Show');
    
    Route::post('/product-application-furnace/{id?}', [ProductApplication::class, 'product_application_furnace_insert_data'])->name('product_application_furnace_insert_data');
    
    Route::get('/product-application-furnace-edit-show/{id?}', [ProductApplication::class, 'product_application_furnace_edit_Show'])->name('product_application_furnace_edit_Show');
    Route::post('/product-application-furnace-edit-show/{id?}', [ProductApplication::class, 'product_application_furnace_edit_update'])->name('product_application_furnace_edit_update');
    Route::get('/product-application-furnace-delete/{id?}', [ProductApplication::class, 'product_application_furnace_delete'])->name('product_application_furnace_delete');
    //  sub-application
    Route::get('/product-sub-application-add/{id}', [ProductApplication::class, 'product_sub_application_add'])->name('product_sub_application_add');
    Route::post('/product-sub-application-store/{id}', [ProductApplication::class, 'product_sub_application_store'])->name('product_sub_application_store');
    Route::get('/product-sub-application-edit/{id}', [ProductApplication::class, 'product_sub_application_edit'])->name('product_sub_application_edit');
    Route::put('/product-sub-application-update/{id}', [ProductApplication::class, 'product_sub_application_update'])->name('product_sub_application_update');
    Route::get('/product-sub-application-destory/{id}', [ProductApplication::class, 'product_sub_application_destory'])->name('product_sub_application_destory');
    Route::post('/product-sub-application-action/{id}', [ProductApplication::class, 'product_sub_application_action'])->name('product_sub_application_action');

    //  application-category
    Route::get('/product-application-category-add/{id}', [ProductApplication::class, 'product_application_category_add'])->name('product_application_category_add');
    Route::post('/product-application-category-store/{id}', [ProductApplication::class, 'product_application_category_store'])->name('product_application_category_store');
    Route::get('/product-application-category-edit/{id}', [ProductApplication::class, 'product_application_category_edit'])->name('product_application_category_edit');
    Route::put('/product-application-category-update/{id}', [ProductApplication::class, 'product_application_category_update'])->name('product_application_category_update');
    Route::get('/product-application-category-destory/{id}', [ProductApplication::class, 'product_application_category_destory'])->name('product_application_category_destory');
    Route::post('/product-application-category-action/{id}', [ProductApplication::class, 'product_application_category_action'])->name('product_application_category_action');

    // product-brands
    Route::get('/product-brands-application', [ProductBrand::class, 'product_brands_Show'])->name('product_brands_Show');
    Route::get('/product-brands-application-add', [ProductBrand::class, 'product_brands_add'])->name('product_brands_add');
    Route::post('/product-brands-store', [ProductBrand::class, 'product_brands_store'])->name('product_brands_store');
    Route::get('/product-brands-edit/{id}', [ProductBrand::class, 'product_brands_edit'])->name('product_brands_edit');
    Route::put('/product-brands-update/{id}', [ProductBrand::class, 'product_brands_update'])->name('product_brands_update');
    Route::get('/product-brands-destory/{id}', [ProductBrand::class, 'product_brands_destory'])->name('product_brands_destory');
    Route::post('/product-brands-action/{id}', [ProductBrand::class, 'product_brands_action'])->name('product_brands_action');
    
    Route::get('/product-brands-remove-brochure/{id?}', [ProductBrand::class, 'product_brands_brochure_remove'])->name('product_brands_brochure_remove');
    
    Route::get('/product-brands-accordian-remove-brochure/{id?}', [ProductBrand::class, 'product_brands_accordian_brochure_remove'])->name('product_brands_accordian_brochure_remove');
    
    Route::get('/product-brands-accordian-remove-specsheet/{id?}', [ProductBrand::class, 'product_brands_accordian_specsheet_remove'])->name('product_brands_accordian_specsheet_remove');
    
    Route::get('/product-brands-solution-action-enable/{id?}', [ProductBrand::class, 'product_brands_solution_action_enable'])->name('product_brands_solution_action_enable');
    Route::get('/product-brands-solution-action-disable/{id?}', [ProductBrand::class, 'product_brands_solution_action_disable'])->name('product_brands_solution_action_disable');

    // brands-application
    Route::get('/brands-application-add/{id}', [ProductBrand::class, 'brands_application_add'])->name('brands_application_add');
    Route::post('/brands-application-store/{id}', [ProductBrand::class, 'brands_application_store'])->name('brands_application_store');
    Route::get('/brands-application-edit/{id}', [ProductBrand::class, 'brands_application_edit'])->name('brands_application_edit');
    Route::put('/brands-application-update/{id}', [ProductBrand::class, 'brands_application_update'])->name('brands_application_update');
    Route::get('/brands-application-destory/{id}', [ProductBrand::class, 'brands_application_destory'])->name('brands_application_destory');
    Route::post('/brands-application-action/{id}', [ProductBrand::class, 'brands_application_action'])->name('brands_application_action');
    
    Route::get('/sustainability-admin-show', [ProductBrand::class, 'sustainability_admin_show'])->name('sustainability_admin_show');
    Route::post('/sustainability-admin-show', [ProductBrand::class, 'sustainability_admin_update'])->name('sustainability_admin_update');

    // brands-category
    Route::get('/brands-category-add/{id}', [ProductBrand::class, 'brands_category_add'])->name('brands_category_add');
    Route::post('/brands-category-store/{id}', [ProductBrand::class, 'brands_category_store'])->name('brands_category_store');
    Route::get('/brands-category-edit/{id}', [ProductBrand::class, 'brands_category_edit'])->name('brands_category_edit');
    Route::put('/brands-category-update/{id}', [ProductBrand::class, 'brands_category_update'])->name('brands_category_update');
    Route::get('/brands-category-destory/{id}', [ProductBrand::class, 'brands_category_destory'])->name('brands_category_destory');
    Route::post('/brands-category-action/{id}', [ProductBrand::class, 'brands_category_action'])->name('brands_category_action');
    
    //brand-properties
    Route::get('/brands-properties-add/{id?}', [ProductBrand::class, 'brands_properties_add'])->name('brands_properties_add');
    Route::post('/brands-properties-store/{id?}', [ProductBrand::class, 'brands_properties_store'])->name('brands_properties_store');
    Route::get('/brands-properties-edit/{id?}', [ProductBrand::class, 'brands_properties_edit'])->name('brands_properties_edit');
    Route::post('/brands-properties-edit/{id?}', [ProductBrand::class, 'brands_property_update'])->name('brands_property_update');
    Route::get('/brands-properties-destory/{id?}', [ProductBrand::class, 'brands_properties_destory'])->name('brands_properties_destory');
    
    //brand-advantages
    Route::get('/brands-advantages-add/{id?}', [ProductBrand::class, 'brands_advantages_add'])->name('brands_advantages_add');
    Route::post('/brands-advantages-store/{id?}', [ProductBrand::class, 'brands_advantages_store'])->name('brands_advantages_store');
    Route::get('/brands-advantages-edit/{id?}', [ProductBrand::class, 'brands_advantages_edit'])->name('brands_advantages_edit');
    Route::post('/brands-advantages-edit/{id?}', [ProductBrand::class, 'brands_advantages_update'])->name('brands_advantages_update');
    Route::get('/brands-advantages-destory/{id?}', [ProductBrand::class, 'brands_advantages_destory'])->name('brands_advantages_destory');
    
    //Brand-accordians
    Route::get('/brands-accordians-add/{id?}', [ProductBrand::class, 'brands_accordians_add'])->name('brands_accordians_add');
    Route::post('/brands-accordians-add/{id?}', [ProductBrand::class, 'brands_accordians_store'])->name('brands_accordians_store');
    Route::get('/brands-accordians-update/{id?}', [ProductBrand::class, 'brands_accordians_update_show'])->name('brands_accordians_update_show');
    Route::post('/brands-accordians1-update/{id?}', [ProductBrand::class, 'brands_accordians_update1'])->name('brands_accordians_update1');
    Route::post('/brands-accordians2-update/{id?}', [ProductBrand::class, 'brands_accordians_update2'])->name('brands_accordians_update2');
    Route::post('/brands-accordians3-update/{id?}', [ProductBrand::class, 'brands_accordians_update3'])->name('brands_accordians_update3');
    Route::post('/brands-accordians4-update/{id?}', [ProductBrand::class, 'brands_accordians_update4'])->name('brands_accordians_update4');
    Route::post('/brands-accordians5-update/{id?}', [ProductBrand::class, 'brands_accordians_update5'])->name('brands_accordians_update5');
    Route::post('/brands-accordians6-update/{id?}', [ProductBrand::class, 'brands_accordians_update6'])->name('brands_accordians_update6');
    Route::post('/brands-accordians7-update/{id?}', [ProductBrand::class, 'brands_accordians_update7'])->name('brands_accordians_update7');
    Route::get('/brands-accordian-destory/{id?}', [ProductBrand::class, 'brands_accordian_destory'])->name('brands_accordian_destory');
    
    Route::get('/brands-accordians-update-edit-show/{id?}', [ProductBrand::class, 'brands_accordians_update_edit_show'])->name('brands_accordians_update_edit_show');
    Route::post('/brands-accordians-update-edit-show/{id?}', [ProductBrand::class, 'brands_accordians_update_edit_show_update'])->name('brands_accordians_update_edit_show_update');
    
    
    Route::post('/brands-accordians-layout-update/{id?}', [ProductBrand::class, 'brands_accordians_layout_update'])->name('brands_accordians_layout_update');
    
    // list application
    Route::get('/list-application-add/{id}', [ProductApplication::class, 'list_application_add'])->name('list_application_add');
    Route::post('/list-application-store/{id}', [ProductApplication::class, 'list_application_store'])->name('list_application_store');
    Route::get('/list-application-edit/{id}', [ProductApplication::class, 'list_application_edit'])->name('list_application_edit');
    Route::put('/list-application-update/{id}', [ProductApplication::class, 'list_application_update'])->name('list_application_update');
    Route::get('/list-application-destory/{id}', [ProductApplication::class, 'list_application_destory'])->name('list_application_destory');
    Route::post('/list-application-action/{id}', [ProductApplication::class, 'list_application_action'])->name('list_application_action');

    // brand application
    Route::get('/brand-application-add/{id}', [ProductApplication::class, 'brand_application_add'])->name('brand_application_add');
    Route::post('/brand-application-store/{id}', [ProductApplication::class, 'brand_application_store'])->name('brand_application_store');
    Route::get('/brand-application-edit/{id}', [ProductApplication::class, 'brand_application_edit'])->name('brand_application_edit');
    Route::put('/brand-application-update/{id}', [ProductApplication::class, 'brand_application_update'])->name('brand_application_update');
    Route::get('/brand-application-destory/{id}', [ProductApplication::class, 'brand_application_destory'])->name('brand_application_destory');
    Route::post('/brand-application-action/{id}', [ProductApplication::class, 'brand_application_action'])->name('brand_application_action');

    //  SEO
    Route::get('list-seo-tags', [App\Http\Controllers\SeoController::class, 'list_seo_tags'])->name('admin.list_seo_tags');
    Route::get('add-seo-tags', [App\Http\Controllers\SeoController::class, 'show_add_seo_tags'])->name('admin.show_add_seo_tags');
    Route::post('add-seo-tags-form', [App\Http\Controllers\SeoController::class, 'add_seo_tags'])->name('admin.add_seo_tags');
    Route::get('edit-seo-tags/{id?}', [App\Http\Controllers\SeoController::class, 'view_seo_tags_details'])->name('admin.view_seo_tags_details');
    Route::post('edit-seo-tags-form', [App\Http\Controllers\SeoController::class, 'edit_seo_tags'])->name('admin.edit_seo_tags');
    Route::get('delete-seo-tags/{id?}', [App\Http\Controllers\SeoController::class, 'delete_seo_tags'])->name('admin.delete_seo_tags');
    Route::get('deactivate-seo-tags/{id?}', [App\Http\Controllers\SeoController::class, 'deactivate_seo_tags'])->name('admin.deactivate_seo_tags');
    Route::get('activate-seo-tags/{id?}', [App\Http\Controllers\SeoController::class, 'activate_seo_tags'])->name('admin.activate_seo_tags');

    //Careers
    Route::get('job-openings', [App\Http\Controllers\SeoController::class, 'job_opening_show'])->name('admin.job_opening_show');
    Route::get('job-openings/add-new', [App\Http\Controllers\SeoController::class, 'job_opening_add_new_show'])->name('admin.job_opening_add_new_show');
    Route::post('job-openings/add-new', [App\Http\Controllers\SeoController::class, 'submit_job_position'])->name('admin.submit_job_position');
    Route::get('job-openings/activate/{id?}', [App\Http\Controllers\SeoController::class, 'job_position_activate'])->name('admin.job_position_activate');
    Route::get('job-openings/deactivate/{id?}', [App\Http\Controllers\SeoController::class, 'job_position_deactivate'])->name('admin.job_position_deactivate');
    Route::get('job-openings/delete/{id?}', [App\Http\Controllers\SeoController::class, 'job_position_delete'])->name('admin.job_position_delete');
    
    Route::get('grow-with-us', [App\Http\Controllers\SeoController::class, 'grow_with_us'])->name('admin.grow_with_us');
    Route::post('grow-with-us', [App\Http\Controllers\SeoController::class, 'grow_with_us_update'])->name('admin.grow_with_us_update');
    Route::get('grow-with-us-images', [App\Http\Controllers\SeoController::class, 'grow_with_us_images_show'])->name('admin.grow_with_us_images_show');
    Route::get('grow-with-us-images/update/{id?}', [App\Http\Controllers\SeoController::class, 'grow_with_us_images_update_show'])->name('admin.grow_with_us_images_update_show');
    Route::put('/grow-with-us-images/update/{id?}', [App\Http\Controllers\SeoController::class, 'grow_with_us_images_update'])->name('admin.grow_with_us_images_update');
    
    Route::get('life-at-capequi', [App\Http\Controllers\SeoController::class, 'life_at_capequi_show'])->name('admin.life_at_capequi_show');
    Route::post('life-at-capequi', [App\Http\Controllers\SeoController::class, 'life_at_capequi_insert'])->name('admin.life_at_capequi_insert');
    Route::get('life-at-capequi-delete/{id?}', [App\Http\Controllers\SeoController::class, 'life_at_capequi_delete'])->name('admin.life_at_capequi_delete');
    
    //image gallery
     Route::get('image-gallery', [App\Http\Controllers\SeoController::class, 'image_gallery_show'])->name('admin.image_gallery_show');
     Route::post('image-gallery', [App\Http\Controllers\SeoController::class, 'image_gallery_insert'])->name('admin.image_gallery_insert');
     
    //solutions
    Route::get('solutions-show', [App\Http\Controllers\SeoController::class, 'solutions_admin_show'])->name('admin.solutions_admin_show');
    Route::post('solutions-show', [App\Http\Controllers\SeoController::class, 'solutions_admin_show_update'])->name('admin.solutions_admin_show_update');
    
    //about-us
    Route::get('about-us-details-show', [App\Http\Controllers\SeoController::class, 'about_us_details_show'])->name('admin.about_us_details_show');
    Route::post('about-us-details-show', [App\Http\Controllers\SeoController::class, 'about_us_details_update'])->name('admin.about_us_details_update');
    
    Route::get('about-us-portfolio-show', [App\Http\Controllers\SeoController::class, 'about_us_portfolio_show'])->name('admin.about_us_portfolio_show');
    Route::post('about-us-portfolio-show', [App\Http\Controllers\SeoController::class, 'about_us_portfolio_update'])->name('admin.about_us_portfolio_update');
    
    Route::get('about-us-our-team-show', [App\Http\Controllers\SeoController::class, 'about_us_our_team_show'])->name('admin.about_us_our_team_show');
    Route::post('about-us-our-team-show', [App\Http\Controllers\SeoController::class, 'about_us_our_team_insert'])->name('admin.about_us_our_team_insert');
    
    Route::get('about-us-our-team-edit-show/{id?}', [App\Http\Controllers\SeoController::class, 'about_us_our_team_edit_show'])->name('admin.about_us_our_team_edit_show');
    Route::post('about-us-our-team-edit-show/{id?}', [App\Http\Controllers\SeoController::class, 'about_us_our_team_update'])->name('admin.about_us_our_team_update');
    Route::get('about-us-our-team-destroy/{id?}', [App\Http\Controllers\SeoController::class, 'about_us_our_team_destory'])->name('admin.about_us_our_team_destory');
    
    //footer content
    
    Route::get('footer-content-show', [App\Http\Controllers\SeoController::class, 'footer_content_show'])->name('admin.footer_content_show');
    Route::post('footer-content-show', [App\Http\Controllers\SeoController::class, 'footer_content__updateshow'])->name('admin.footer_content__updateshow');
    
    //contact
    Route::get('contact-us-show', [App\Http\Controllers\SeoController::class, 'admin_contact_us_show'])->name('admin.admin_contact_us_show');
    Route::post('contact-us-show', [App\Http\Controllers\SeoController::class, 'admin_contact_us_update'])->name('admin.admin_contact_us_update');
    
    Route::get('contact-us-submission-list', [App\Http\Controllers\SeoController::class, 'admin_contact_us_submission_list_show'])->name('admin.admin_contact_us_submission_list_show');
    
    // event-news
    Route::get('/event-news', [EventsController::class, 'event_news_Show'])->name('event_news_Show');
    Route::get('/event-news-add', [EventsController::class, 'event_news_add'])->name('event_news_add');
    Route::post('/event-news-store', [EventsController::class, 'event_news_store'])->name('event_news_store');
    Route::get('/event-news-edit/{id}', [EventsController::class, 'event_news_edit'])->name('event_news_edit');
    Route::put('/event-news-update/{id}', [EventsController::class, 'event_news_update'])->name('event_news_update');
    Route::get('/event-news-destory/{id}', [EventsController::class, 'event_news_destory'])->name('event_news_destory');
    Route::post('/event-news-action/{id}', [EventsController::class, 'event_news_action'])->name('event_news_action');
    Route::post('/event-news-home-action/{id}', [EventsController::class, 'event_news_home_action'])->name('event_news_home_action');
    
    Route::post('/event-priority-update', [EventsController::class, 'event_priority_update'])->name('event_priority_update');
    
    Route::get('/event-news-images/{id?}', [EventsController::class, 'event_news_images_show'])->name('event_news_images_show');
    Route::post('/event-news-images/{id?}', [EventsController::class, 'event_news_images_upload_insert'])->name('event_news_images_upload_insert');
    Route::get('/event-news-images/destroy/{id?}', [EventsController::class, 'event_news_images_destroy'])->name('event_news_images_destroy');

    // banner
    Route::get('/banners', [Banner::class, 'banner_Show'])->name('banner_Show');
    Route::get('/banner-add', [Banner::class, 'banner_add'])->name('banner_add');
    Route::post('/banner-store', [Banner::class, 'banner_store'])->name('banner_store');
    Route::get('/banner-edit/{id}', [Banner::class, 'banner_edit'])->name('banner_edit');
    Route::put('/banner-update/{id}', [Banner::class, 'banner_update'])->name('banner_update');
    Route::get('/banner-destory/{id}', [Banner::class, 'banner_destory'])->name('banner_destory');
    Route::post('/banner-action/{id}', [Banner::class, 'banner_action'])->name('banner_action');

    Route::get('/inner-page-banners', [Banner::class, 'inner_page_banner_Show'])->name('inner_page_banner_Show');
    Route::post('/inner-page-banners', [Banner::class, 'inner_page_banner_insert'])->name('inner_page_banner_insert');
    Route::get('/inner-page-banners-edit/{id?}', [Banner::class, 'inner_page_banner_edit_Show'])->name('inner_page_banner_edit_Show');
    Route::post('/inner-page-banners-edit/{id?}', [Banner::class, 'inner_page_banner_edit_update'])->name('inner_page_banner_edit_update');
    Route::get('/inner-page-banners-destory/{id?}', [Banner::class, 'inner_page_banner_destory'])->name('inner_page_banner_destory');
    
     // about-home
    Route::get('/about-home', [AbouthomeController::class, 'about_home_Show'])->name('about_home_Show');
    Route::get('/about-home/{id}', [AbouthomeController::class, 'about_home_edit'])->name('about_home_edit');
    Route::put('/about-home/{id}', [AbouthomeController::class, 'about_home_update'])->name('about_home_update');

    // image
    Route::get('/about-image', [AbouthomeController::class, 'about_image_Show'])->name('about_image_Show');
    Route::get('/about-image/{id}', [AbouthomeController::class, 'about_image_edit'])->name('about_image_edit');
    Route::put('/about-image/{id}', [AbouthomeController::class, 'about_image_update'])->name('about_image_update');

});