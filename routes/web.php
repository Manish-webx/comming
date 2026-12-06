<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DepartmentsController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\RolesController;
use App\Http\Controllers\admin\UsersController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\front\FrontController;
use App\Http\Controllers\front\BlogController;
use App\Http\Controllers\MetatagController;
use App\Http\Controllers\front\FrontPropertyController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\front\SitemapController;

use App\Http\Controllers\TypeController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Hash;

/*Artisan::call('cache:clear');
Artisan::call('route:cache');
 Artisan::call('config:cache');
 Artisan::call('view:clear');
//use App\Http\Controllers\web\DashboardController;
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

Auth::routes();

// 404 redirect pages
Route::fallback(function () {
    return Redirect::to('/page-not-found', 301);
    //return abort(404);
    //return view('front/404_page_not_found');
});
// 404 redirect pages

Route::get('admin', function () {
    return view('auth/login');
});

Route::get('/page-not-found',[FrontController::class,'page_not_found']);

/*new login*/
//Route::get('console', 'Auth\LoginController@showLoginForm');
//Auth::route(['login' => false]);
/*new login*/

Route::group(['middleware'=>['auth']], function(){
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
Route::resource('departments', DepartmentsController::class);
Route::resource('permissions', PermissionController::class);
Route::resource('roles', RolesController::class);
Route::resource('users', FaqController::class);

Route::get('/news/listing', [App\Http\Controllers\NewsController::class, 'index']);//->name('home');
Route::get('/news/create', [App\Http\Controllers\NewsController::class, 'create']);
Route::post('/news/store', [App\Http\Controllers\NewsController::class, 'store']);
Route::get('/news/edit/{id}', [App\Http\Controllers\NewsController::class, 'edit']);
Route::post('/news/update/{id}', [App\Http\Controllers\NewsController::class, 'update']);
Route::get('/news/destroy/{id}', [App\Http\Controllers\NewsController::class, 'destroy']);


Route::get('/blog/listing', [App\Http\Controllers\BlogsController::class, 'index']);//->name('home');
Route::get('/blog/create', [App\Http\Controllers\BlogsController::class, 'create']);
Route::post('/blog/store', [App\Http\Controllers\BlogsController::class, 'store']);
Route::get('/blog/edit/{id}', [App\Http\Controllers\BlogsController::class, 'edit']);
Route::post('/blog/update/{id}', [App\Http\Controllers\BlogsController::class, 'update']);
Route::get('/blog/destroy/{id}', [App\Http\Controllers\BlogsController::class, 'destroy']);


Route::resource('testimonial', TestimonialController::class);
//Route::resource('service', ServiceController::class);

Route::get('/set_admin_lang/{lang}', [App\Http\Controllers\CustomSessionController::class, 'set_admin_lang']);
Route::get('/faq/listing', [App\Http\Controllers\FaqController::class, 'index']);//->name('home');
Route::get('/faq/create', [App\Http\Controllers\FaqController::class, 'create']);
Route::post('/faq/store', [App\Http\Controllers\FaqController::class, 'store']);
Route::get('/faq/edit/{id}', [App\Http\Controllers\FaqController::class, 'edit']);
Route::post('/faq/update/{id}', [App\Http\Controllers\FaqController::class, 'update']);
Route::get('/faq/destroy/{id}', [App\Http\Controllers\FaqController::class, 'destroy']);



Route::get('/page/listing', [App\Http\Controllers\PageController::class, 'index']);//->name('home');
Route::get('/page/create', [App\Http\Controllers\PageController::class, 'create']);
Route::post('/page/store', [App\Http\Controllers\PageController::class, 'store']);
Route::get('/page/edit/{id}', [App\Http\Controllers\PageController::class, 'edit']);
Route::post('/page/update/{id}', [App\Http\Controllers\PageController::class, 'update']);
Route::get('/page/destroy/{id}', [App\Http\Controllers\PageController::class, 'destroy']);

Route::get('/partner/listing', [App\Http\Controllers\PartnerController::class, 'index']);//->name('home');
Route::get('/partner/create', [App\Http\Controllers\PartnerController::class, 'create']);
Route::post('/partner/store', [App\Http\Controllers\PartnerController::class, 'store']);
Route::get('/partner/destroy/{id}', [App\Http\Controllers\PartnerController::class, 'destroy']);

Route::get('/category/listing', [App\Http\Controllers\CategoryController::class, 'index']);//->name('home');
Route::get('/category/create', [App\Http\Controllers\CategoryController::class, 'create']);
Route::post('/category/store', [App\Http\Controllers\CategoryController::class, 'store']);
Route::get('/category/edit/{id}', [App\Http\Controllers\CategoryController::class, 'edit']);
Route::post('/category/update/{id}', [App\Http\Controllers\CategoryController::class, 'update']);
Route::get('/category/destroy/{id}', [App\Http\Controllers\CategoryController::class, 'destroy']);

Route::get('/metatag/listing', [App\Http\Controllers\MetatagController::class, 'index']);//->name('home');
Route::get('/metatag/create', [App\Http\Controllers\MetatagController::class, 'create']);
Route::post('/metatag/store', [App\Http\Controllers\MetatagController::class, 'store']);
Route::get('/metatag/edit/{id}', [App\Http\Controllers\MetatagController::class, 'edit']);
Route::post('/metatag/update/{id}', [App\Http\Controllers\MetatagController::class, 'update']);
Route::get('/metatag/destroy/{id}', [App\Http\Controllers\MetatagController::class, 'destroy']);

Route::get('/builder/listing', [App\Http\Controllers\BuilderController::class, 'index']);//->name('home');
Route::get('/builder/create', [App\Http\Controllers\BuilderController::class, 'create']);
Route::post('/builder/store', [App\Http\Controllers\BuilderController::class, 'store']);
Route::get('/builder/edit/{id}', [App\Http\Controllers\BuilderController::class, 'edit']);
Route::post('/builder/update/{id}', [App\Http\Controllers\BuilderController::class, 'update']);
Route::get('/builder/destroy/{id}', [App\Http\Controllers\BuilderController::class, 'destroy']);

Route::get('/projectstatus/listing', [App\Http\Controllers\ProjectstatusController::class, 'index']);//->name('home');
Route::get('/projectstatus/create', [App\Http\Controllers\ProjectstatusController::class, 'create']);
Route::post('/projectstatus/store', [App\Http\Controllers\ProjectstatusController::class, 'store']);
Route::get('/projectstatus/edit/{id}', [App\Http\Controllers\ProjectstatusController::class, 'edit']);
Route::post('/projectstatus/update/{id}', [App\Http\Controllers\ProjectstatusController::class, 'update']);
Route::get('/projectstatus/destroy/{id}', [App\Http\Controllers\ProjectstatusController::class, 'destroy']);

Route::get('/city/listing', [App\Http\Controllers\CityController::class, 'index']);//->name('home');
Route::get('/city/create', [App\Http\Controllers\CityController::class, 'create']);
Route::post('/city/store', [App\Http\Controllers\CityController::class, 'store']);
Route::get('/city/edit/{id}', [App\Http\Controllers\CityController::class, 'edit']);
Route::post('/city/update/{id}', [App\Http\Controllers\CityController::class, 'update']);
Route::get('/city/destroy/{id}', [App\Http\Controllers\CityController::class, 'destroy']);

Route::get('/location/listing', [App\Http\Controllers\LocationController::class, 'index']);//->name('home');
Route::get('/location/create', [App\Http\Controllers\LocationController::class, 'create']);
Route::post('/location/store', [App\Http\Controllers\LocationController::class, 'store']);
Route::get('/location/edit/{id}', [App\Http\Controllers\LocationController::class, 'edit']);
Route::post('/location/update/{id}', [App\Http\Controllers\LocationController::class, 'update']);
Route::get('/location/destroy/{id}', [App\Http\Controllers\LocationController::class, 'destroy']);

Route::get('/amenities/listing', [App\Http\Controllers\AmenitiesController::class, 'index']);//->name('home');
Route::get('/amenities/create', [App\Http\Controllers\AmenitiesController::class, 'create']);
Route::post('/amenities/store', [App\Http\Controllers\AmenitiesController::class, 'store']);
Route::get('/amenities/edit/{id}', [App\Http\Controllers\AmenitiesController::class, 'edit']);
Route::post('/amenities/update/{id}', [App\Http\Controllers\AmenitiesController::class, 'update']);
Route::get('/amenities/destroy/{id}', [App\Http\Controllers\AmenitiesController::class, 'destroy']);

Route::get('/property/listing', [App\Http\Controllers\PropertyController::class, 'index']);//->name('home');
Route::get('/property/create', [App\Http\Controllers\PropertyController::class, 'create']);
Route::post('/property/store', [App\Http\Controllers\PropertyController::class, 'store']);
Route::get('/property/edit/{id}', [App\Http\Controllers\PropertyController::class, 'edit']);
Route::post('/property/update/{id}', [App\Http\Controllers\PropertyController::class, 'update']);
Route::get('/property/destroy/{id}', [App\Http\Controllers\PropertyController::class, 'destroy']);
Route::get('/property/destroy_gallery/{id}/{pid}', [App\Http\Controllers\PropertyController::class, 'destroy_gallery']);
Route::get('/property/destroy_site_plan_data/{id}/{pid}', [App\Http\Controllers\PropertyController::class, 'destroy_site_plan_data']);
Route::get('/property/destroy_unit_data/{id}/{pid}', [App\Http\Controllers\PropertyController::class, 'destroy_unit_data']);
Route::any('/property/get_location_ajax/{id}', [App\Http\Controllers\PropertyController::class, 'get_location_ajax']);
Route::get('/property/destroy_que_ans_data/{id}/{pid}', [App\Http\Controllers\PropertyController::class, 'destroy_que_ans_data']);

Route::post('property/updateGalleryAlt', [App\Http\Controllers\PropertyController::class, 'updateGalleryAlt']);
Route::post('property/updateFloorPlanData', [App\Http\Controllers\PropertyController::class, 'updateFloorPlanData']);



Route::get('/service/listing', [App\Http\Controllers\ServiceController::class, 'index']);//->name('home');
Route::get('/service/create', [App\Http\Controllers\ServiceController::class, 'create']);
Route::post('/service/store', [App\Http\Controllers\ServiceController::class, 'store']);
Route::get('/service/edit/{id}', [App\Http\Controllers\ServiceController::class, 'edit']);
Route::post('/service/update/{id}', [App\Http\Controllers\ServiceController::class, 'update']);
Route::get('/service/destroy/{id}', [App\Http\Controllers\ServiceController::class, 'destroy']);

Route::get('/socialconnect/listing', [App\Http\Controllers\SocialconnectController::class, 'index']);//->name('home');
Route::get('/socialconnect/create', [App\Http\Controllers\SocialconnectController::class, 'create']);
Route::post('/socialconnect/store', [App\Http\Controllers\SocialconnectController::class, 'store']);
Route::get('/socialconnect/edit/{id}', [App\Http\Controllers\SocialconnectController::class, 'edit']);
Route::post('/socialconnect/update/{id}', [App\Http\Controllers\SocialconnectController::class, 'update']);
Route::get('/socialconnect/destroy/{id}', [App\Http\Controllers\SocialconnectController::class, 'destroy']);


Route::get('/lifeatcominkeys/listing', [App\Http\Controllers\LifeatcominkeysController::class, 'index']);//->name('home');
Route::get('/lifeatcominkeys/create', [App\Http\Controllers\LifeatcominkeysController::class, 'create']);
Route::post('/lifeatcominkeys/store', [App\Http\Controllers\LifeatcominkeysController::class, 'store']);
Route::get('/lifeatcominkeys/edit/{id}', [App\Http\Controllers\LifeatcominkeysController::class, 'edit']);
Route::post('/lifeatcominkeys/update/{id}', [App\Http\Controllers\LifeatcominkeysController::class, 'update']);
Route::get('/lifeatcominkeys/destroy/{id}', [App\Http\Controllers\LifeatcominkeysController::class, 'destroy']);


Route::get('/banner/listing', [App\Http\Controllers\BannerController::class, 'index']);//->name('home');
Route::get('/banner/create', [App\Http\Controllers\BannerController::class, 'create']);
Route::post('/banner/store', [App\Http\Controllers\BannerController::class, 'store']);
Route::get('/banner/edit/{id}', [App\Http\Controllers\BannerController::class, 'edit']);
Route::post('/banner/update/{id}', [App\Http\Controllers\BannerController::class, 'update']);
Route::get('/banner/destroy/{id}', [App\Http\Controllers\BannerController::class, 'destroy']);

//Route::get('/naseem-arsh', [App\Http\Controllers\TypeController::class, 'index']);


Route::get('/management/listing', [App\Http\Controllers\ManagementController::class, 'index']);//->name('home');
Route::get('/management/create', [App\Http\Controllers\ManagementController::class, 'create']);
Route::post('/management/store', [App\Http\Controllers\ManagementController::class, 'store']);
Route::get('/management/edit/{id}', [App\Http\Controllers\ManagementController::class, 'edit']);
Route::post('/management/update/{id}', [App\Http\Controllers\ManagementController::class, 'update']);
Route::get('/management/destroy/{id}', [App\Http\Controllers\ManagementController::class, 'destroy']);

    /* start property type routes */
    Route::get('/property_type/listing', [App\Http\Controllers\TypeController::class, 'listing']);
    Route::get('/property_type/create', [App\Http\Controllers\TypeController::class, 'create']);
    Route::post('/property_type/store', [App\Http\Controllers\TypeController::class, 'store']);
    Route::get('/property_type/edit/{id}', [App\Http\Controllers\TypeController::class, 'edit']);
    Route::post('/property_type/update/{id}', [App\Http\Controllers\TypeController::class, 'update']);
    Route::get('/property_type/destroy/{id}', [App\Http\Controllers\TypeController::class, 'destroy']);
    
    /* end property type routes */
    
Route::get('/reward/listing', [App\Http\Controllers\RewardController::class, 'index']);//->name('home');
Route::get('/reward/create', [App\Http\Controllers\RewardController::class, 'create']);
Route::post('/reward/store', [App\Http\Controllers\RewardController::class, 'store']);
Route::get('/reward/edit/{id}', [App\Http\Controllers\RewardController::class, 'edit']);
Route::post('/reward/update/{id}', [App\Http\Controllers\RewardController::class, 'update']);
Route::get('/reward/destroy/{id}', [App\Http\Controllers\RewardController::class, 'destroy']);

});
///
Route::any('/property_get_location_data', [App\Http\Controllers\PropertyController::class, 'get_location_data']);

Route::get('/',[FrontController::class,'index']);
Route::get('/about-us',[FrontController::class,'about_us']);
Route::get('/contact-us',[FrontController::class,'contact_us']);
Route::get('/blogs',[BlogController::class,'listing']);
Route::get('/blog/{slug}.html',[BlogController::class,'details']);
Route::get('/career',[FrontController::class,'career']);
Route::any('/properties',[FrontPropertyController::class,'listing']);
Route::any('/properties/{slug}',[FrontPropertyController::class,'details']);
Route::get('/news-events',[FrontController::class,'socialConnect']);
Route::any('/send-mail',[FrontController::class,'sendMail']);
Route::get('/privacy-policy',[FrontController::class,'privacy_policy']);
Route::get('/terms-conditions',[FrontController::class,'terms_and_conditions']);
Route::get('/copyright-policy',[FrontController::class,'copyright']);
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::any('/property/{type}',[FrontPropertyController::class,'property_by_category']);
Route::any('/property-search',[FrontPropertyController::class,'property_search']);
Route::any('/builder',[FrontPropertyController::class,'builder_listing']);
Route::any('/property-detail/{slug}',[FrontPropertyController::class,'details']);



Route::get('/life-at-coming-key',[FrontController::class,'lifeAtComingKeys']);
Route::get('/gallery',[FrontController::class,'gallery'])->name('gallery');
Route::get('/awards-recognition',[FrontController::class,'awardsRecognition']);

Route:: get('generate_pwd', function () {
    $raw_pwd = Str::random(8);
    $hashedPassword = Hash::make($raw_pwd);
    DB::table('users')->where('id', '1')->update(['password' => $hashedPassword]);
   return $raw_pwd.' - '.$hashedPassword;
});