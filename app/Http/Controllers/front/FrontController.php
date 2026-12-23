<?php

namespace App\Http\Controllers\front;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Property;
use App\Models\Projectstatus;
use App\Models\Builder;
use App\Models\Amenities;
use App\Models\City;
use App\Models\Location;
use Mail;
use App\Mail\NaseemMail;
use Artisan;
class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response //1,4,3,7,29
     */
    public function index()
    {      
        //Artisan::call('cache:clear');
        //Artisan::call('route:cache');
        //Artisan::call('config:cache');
        //Artisan::call('view:clear'); 
 
        $BuilderData = DB::table('builders')->select(['id','title','image','slug','img_alt'])->inRandomOrder()->where(['status'=>'1'])->orderBy('id', 'desc')->limit(12)->get();
        $CityData = DB::table('city')->select(['id','title','slug'])->where(['status'=>'1'])->orderBy('title', 'asc')->get();
        $newsListData = DB::table('news')->select(['title','image','description','created_at','img_alt'])->where(['status'=>'1'])->orderBy('id', 'desc')->limit(5)->get();
        $blogsListData = DB::table('blogs')->select(['title','image','description','created_at','slug','img_alt'])->where(['status'=>'1'])->orderBy('id', 'desc')->limit(5)->get();
        $testimonialsListData = DB::table('testimonials')->select(['type','title','image','description','department','img_alt'])->where(['status'=>'1'])->orderBy('id', 'desc')->limit(5)->get();
        //$bannerData = DB::table('banners')->select(['title','image'])->where(['status'=>'1'])->orderBy('sequence', 'asc')->limit(6)->get();
        $managementsData = DB::table('managements')->select(['title','image','position','img_alt'])->where(['status'=>'1'])->orderBy('sequence', 'asc')->limit(12)->get();
        $home_property =   DB::table('property as p')
        ->leftJoin('city as c', 'p.city', '=', 'c.id')
        ->leftJoin('location as l', 'p.location', '=', 'l.id')
        ->select('p.title','p.id','p.slug','p.image','l.title as location_name','c.title as city_name')
        ->where(['p.status'=>'1'])->limit('8')->get();
         $rewardsData = DB::table('rewards')->orderBy('id', 'desc')->get();//->limit('10')
        return view('front/home')->with(['rewards_data'=>$rewardsData,'home_property'=>$home_property,'blogs'=>$blogsListData,'builder'=>$BuilderData,'city'=>$CityData,'news'=>$newsListData,'testimonials'=>$testimonialsListData,'managements'=>$managementsData]);
    }

    public function about_us()
    {      
        $testimonialsListData = DB::table('testimonials')->select(['title','image','description'])->where(['status'=>'1'])->orderBy('id', 'desc')->limit(5)->get();
        $rewardsData = DB::table('rewards')->orderBy('id', 'desc')->get();
        return view('front/about_us')->with(['testimonials'=>$testimonialsListData,'rewards'=>$rewardsData]);
    }
    public function privacy_policy()
    {      
        $page_data = get_page_data(4);
        return view('front/privacy-policy')->with(['page_data'=>$page_data]);
    }
    public function terms_and_conditions()
    {    
        $page_data = get_page_data(5);  
        return view('front/terms-conditions')->with(['page_data'=>$page_data]);
    }
    public function copyright()
    {    
        $page_data = get_page_data(6);   
        return view('front/copyright')->with(['page_data'=>$page_data]);
    }

    public function services()
    {      
        $serviceData = DB::table('services')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/services')->with(['services'=>$serviceData]);
    }

    public function socialConnect()
    {      
        $serviceData = DB::table('socialconnect')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/social-connect')->with(['services'=>$serviceData]);
    }
    
    public function lifeAtComingKeys()
    {      
        $serviceData = DB::table('lifeatelitepro')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/life-at-coming-keys')->with(['services'=>$serviceData]);
    }
    
    public function contact_us()
    {      
        return view('front/contact_us');
    }

    public function career()
    {      
        $faqs = DB::table('faqs')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/career')->with(['faqs'=>$faqs]);
    }

    public function news_event()
    {      
        $newsData = DB::table('news')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/news-event')->with(['news'=>$newsData]);
    }

    public function news_event_details($slug)
    {      
        $newsListData = DB::table('news')->where(['status'=>'1'])->orderBy('id', 'desc')->inRandomOrder()
        ->limit(3)
        ->get();
        $newsData = DB::table('news')->where(['slug'=>$slug])->first();
        return view('front/news-event-details')->with(['news'=>$newsData,'news_list'=>$newsListData]);
    }

    public function sendMail(Request $request)
    {
        $mailData = $request;
        
        $recipients = [
            'hr@comingkeys.com',
            'shalinigugnani22@gmail.com',
            'rajanraheja09@gmail.com',
            //'anaseem711@gmail.com',
            'milangaur686@gmail.com',
        ];
        Mail::to($recipients)->send(new NaseemMail($mailData)); 
        
        $leadResponse = sendToLeadrat($mailData);
        //return $leadResponse;
        //Mail::to('hr@comingkeys.com')->send(new NaseemMail($mailData)); 
        //Mail::to('shalinigugnani22@gmail.com')->send(new NaseemMail($mailData)); 
        //Mail::to('rajanraheja09@gmail.com')->send(new NaseemMail($mailData)); 
        //Mail::to('anaseem711@gmail.com')->send(new NaseemMail($mailData)); 
        //Mail::to('milangaur686@gmail.com')->send(new NaseemMail($mailData)); 
        $redirect_url = $request->redirect_url;
        return redirect()->to($redirect_url)->with('success','<b><strong>Thank You</strong> for Getting in Touch With Us. Our Real Estate Expert will Reach You Shortly! </b>');
    }
    
    public function location()
    {
        $page_data = get_page_data(3);
        $CityData = DB::table('city')->select(['id','title','slug','image'])->where(['status'=>'1'])->orderBy('title', 'asc')->get();
        return view('front/location')->with(['city'=>$CityData,'page_data'=>$page_data]);
    }
    
    public function gallery()
    {      
        $events = DB::table('banners')->where(['status'=>'1'])->orderBy('id', 'asc')->get();
        return view('front/gallery')->with(['result'=>$events]);
    }
    
    public function awardsRecognition()
    {      
        $rewardsData = DB::table('rewards')->orderBy('id', 'desc')->get();
        return view('front/awards')->with(['rewards'=>$rewardsData]);
    }
    
    public function page_not_found()
    {      
        return response()->view('front/404_page_not_found', [], 404);
    }
}


