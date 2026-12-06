<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use DB;
use Session;
use Cviebrock\EloquentSluggable\Services\SlugService;
use App\Models\Property;
use App\Models\Projectstatus;
use App\Models\Builder;
use App\Models\Amenities;
use App\Models\City;
use App\Models\Type;
use Artisan;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $FaqData = Property::getPropertyData();
        return view('admin.property.index')->with("result",$FaqData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $project_status = Projectstatus::getProjectstatusData();
        $builder = Builder::getBuilderData();
        $amenities = Amenities::getAmenitiesData();
        $city = City::getCItyData();
        $type = Type::all();
        return view('admin.property.create')->with(["property_status"=>$project_status,'builder'=>$builder,'amenities'=>$amenities,'city'=>$city,'type'=>$type]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            ]);

            if($request->hasFile('image')){
                $image = time().'.'.$request->image->extension();
                $request->image->move(public_path('uploads/property'), $image);
            }else{
                $image  = "";
            }
            if($request->hasFile('brochure')){
                $brochure = time().'.'.$request->brochure->extension();
                $request->brochure->move(public_path('uploads/property'), $brochure);
            }else{
                $brochure  = "";
            }   //implode(" ",$arr)
            
            $ins_data = Property::create([
                    'title'=>$request->title,
                    'slug'=> $request->slug,
                    'type'=>$request->type ,
                    'price'=>$request->price ,
                    'price_sqft'=>$request->price_sqft ,
                    'area'=>$request->area ,
                    'rera_reg'=>$request->rera_reg ,
                    'overview'=>$request->overview ,
                    'video_url'=>$request->video_url ,
                    'map_url'=>$request->map_url ,
                    'video_url'=>$request->video_url ,
                    'city'=>$request->city ,
                    'location'=>$request->location ,
                    'amenities'=>(!empty($request->amenities))?implode(',',$request->amenities):'' ,
                    'key_highlights'=>(!empty($request->key_highlights))?implode(',',$request->key_highlights):'' ,
                    'location_advantage'=>(!empty($request->location_advantage))?implode(',',$request->location_advantage):'',
                    'property_status'=>$request->property_status,
                    'builder'=>$request->builder ,
                    'image'=>$image ,
                    'brochure'=>$brochure,
                    //'meta_title'=>$request->meta_title,
                    //'meta_keywords'=>$request->meta_keywords,
                    //'meta_description'=>$request->meta_description,
                    'short_overview' =>$request->short_overview,
                    'status'=>$request->status,
                    'filter_price' =>str_replace('.','',$request->filter_price),
                    'payment_plan'=>$request->payment_plan,
                    'img_alt'=>$request->main_img_alt,
                ]);
                if($request->hasfile('gallery'))
                {

                   foreach($request->file('gallery')  as $imk => $image)
                   {
                       $imgData = array();
                       $file_name= time().$image->getClientOriginalName();
                       $img_alt = $request->img_alt;
                       $image->move(public_path('uploads/property'), $file_name);
                       $imgData['image'] = $file_name;
                       $imgData['pro_id'] = $ins_data->id;
                       $imgData['img_alt'] = $img_alt[$imk];
                       DB::table('tbl_property_gallery')->insert($imgData);
                   }
                }

                if(is_array($request->unit_type) && count($request->unit_type)>0)
                {
                    $unit_area = $request->unit_area;
                    $unit_price = $request->unit_price;
                   foreach($request->unit_type as $uk => $uv)
                   {
                       $unitData = array();
                       $unitData['pro_id'] = $ins_data->id;
                       $unitData['unit_type'] = $uv;
                       $unitData['unit_area'] = $unit_area[$uk];
                       $unitData['unit_price'] = $unit_price[$uk];
                       DB::table('tbl_property_price_list')->insert($unitData);
                   }
                }
                if(is_array($request->question) && count($request->question)>0)
                {
                    $que = $request->question;
                    $ans = $request->answer;
                   foreach($request->question as $qk => $qv)
                   {
                       $queData = array();
                       $queData['pro_id'] = $ins_data->id;
                       $queData['question'] = $qv;
                       $queData['answer'] = $ans[$qk];
                       DB::table('tbl_property_que_ans')->insert($queData);
                   }
                }
                
                 if(is_array($request->site_plan) && count($request->site_plan)>0)
                {
                   foreach($request->file('site_plan_image') as $pik => $plan_image)
                   {
                       $plan_title = $request->site_plan;
                       $site_plan_image_alt = $request->site_plan_image_alt;
                       $imgData = array();
                       $file_name= time().$plan_image->getClientOriginalName();
                       $plan_image->move(public_path('uploads/site_plan'), $file_name);
                       $imgData['title'] = $plan_title[$pik];
                       $imgData['image'] = $file_name;
                       $imgData['pro_id'] = $ins_data->id;
                       $imgData['img_alt'] = $site_plan_image_alt[$pik];
                       DB::table('tbl_property_site_plan')->insert($imgData);
                   }
                }
            return redirect()->to('property/listing')->with('success','Record Added Successfully !');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $PropertyData = Property::where(['id'=>$id])->first();
        $project_status = Projectstatus::getProjectstatusData();
        $builder = Builder::getBuilderData();
        $amenities = Amenities::getAmenitiesData();
        $city = City::getCItyData();
        $GalleryData = DB::table('tbl_property_gallery')->where(['pro_id'=>$id])->get();
        $unitPriceData = DB::table('tbl_property_price_list')->where(['pro_id'=>$id])->get();
        $QueAnsData = DB::table('tbl_property_que_ans')->where(['pro_id'=>$id])->get();
        $sitePlan = DB::table('tbl_property_site_plan')->where(['pro_id'=>$id])->get();
        $locationData = DB::table('location')->where(['city_id'=>$PropertyData->city])->get();
        $type = Type::all()->sortByDesc("id");
        return view('admin.property.update')->with(['type'=>$type,"result"=>$PropertyData,"property_status"=>$project_status,'builder'=>$builder,'amenities'=>$amenities,'city'=>$city,'gallery'=>$GalleryData,'unitPrice'=>$unitPriceData,'locationData'=>$locationData,'QueAnsData'=>$QueAnsData,'sitePlan'=>$sitePlan]);
    }

    public function get_location_data(Request $request)
    {
        /*Artisan::call('cache:clear');
Artisan::call('route:cache');
 Artisan::call('config:cache');
 Artisan::call('view:clear');*/
        $locationData = DB::table('location')->where(['city_id'=>$request->city_id])->orderBy("sequence", "ASC")->get();
        $sel_opt = "<option value=''>Please select</option>";
        if(!empty($locationData)){
            foreach($locationData as $location)
            {
                $sel_opt .= "<option value='".$location->id."'>".$location->title."</option>";
            }
        }
        echo $sel_opt;
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);
        if($request->hasFile('image')){
            $image = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/property'), $image);
        }else{
            $image  = $request->old_img;
        }
        if($request->hasFile('brochure')){
            $brochure = time().'.'.$request->brochure->extension();
            $request->brochure->move(public_path('uploads/property'), $brochure);
        }else{
            $brochure  = $request->old_brochure;
        }
        //print_r($request->key_highlights); die;
        Property ::find($id)->update([
            'title'=>$request->title,
            'slug'=> $request->slug,
            'type'=>$request->type ,
            'price'=>$request->price ,
            'price_sqft'=>$request->price_sqft ,
            'area'=>$request->area ,
            'rera_reg'=>$request->rera_reg ,
            'overview'=>$request->overview ,
            'video_url'=>$request->video_url ,
            'map_url'=>$request->map_url ,
            'video_url'=>$request->video_url ,
            'city'=>$request->city ,
            'location'=>$request->location ,
            'amenities'=>(!empty($request->amenities))?implode(',',$request->amenities):'' ,
            'key_highlights'=>(!empty($request->key_highlights))?implode(',',$request->key_highlights):'' ,
            'property_status'=>$request->property_status ,
            'builder'=>$request->builder ,'image'=>$image ,
            'brochure'=>$brochure,
            'location_advantage'=>(!empty($request->location_advantage))?implode(',',$request->location_advantage):'',
            'status'=>$request->status,
            //'meta_title'=>$request->meta_title,
            //'meta_keywords'=>$request->meta_keywords,
            //'meta_description'=>$request->meta_description,
            'short_overview' =>$request->short_overview,
            'filter_price' =>str_replace('.','',$request->filter_price),
            'payment_plan'=>$request->payment_plan,
            'img_alt'=>$request->main_img_alt,
        ]);
        if($request->hasfile('gallery'))
                {

                   foreach($request->file('gallery') as $imk => $image)
                   {
                       $imgData = array();
                       $img_alt = $request->img_alt;
                       $file_name= time().$image->getClientOriginalName();
                       $image->move(public_path('uploads/property'), $file_name);
                       $imgData['image'] = $file_name;
                       $imgData['pro_id'] = $id;
                       $imgData['img_alt'] = $img_alt[$imk];
                       DB::table('tbl_property_gallery')->insert($imgData);
                   }
                }

                if(is_array($request->unit_type) && count($request->unit_type)>0)
                {
                    $unit_area = $request->unit_area;
                    $unit_price = $request->unit_price;
                   foreach($request->unit_type as $uk => $uv)
                   {
                       $unitData = array();
                       $unitData['pro_id'] = $id;
                       $unitData['unit_type'] = $uv;
                       $unitData['unit_area'] = $unit_area[$uk];
                       $unitData['unit_price'] = $unit_price[$uk];
                       DB::table('tbl_property_price_list')->insert($unitData);
                   }
                }
                if(is_array($request->question) && count($request->question)>0)
                {
                    $que = $request->question;
                    $ans = $request->answer;
                   foreach($request->question as $qk => $qv)
                   {
                       $queData = array();
                       $queData['pro_id'] = $id;
                       $queData['question'] = $qv;
                       $queData['answer'] = $ans[$qk];
                       DB::table('tbl_property_que_ans')->insert($queData);
                   }
                }
                
                if(is_array($request->site_plan) && count($request->site_plan)>0)
                {
                   foreach($request->file('site_plan_image') as $pik => $plan_image)
                   {
                       $plan_title = $request->site_plan;
                       $site_plan_image_alt = $request->site_plan_image_alt;
                       $imgData = array();
                       $file_name= time().$plan_image->getClientOriginalName();
                       $plan_image->move(public_path('uploads/site_plan'), $file_name);
                       $imgData['title'] = $plan_title[$pik];
                       $imgData['image'] = $file_name;
                       $imgData['pro_id'] = $id;
                       $imgData['img_alt'] = $site_plan_image_alt[$pik];
                       DB::table('tbl_property_site_plan')->insert($imgData);
                   }
                }
        return redirect()->to('property/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Property::destroy($id);
        return redirect()->to('property/listing')->with('success','Record Deleted successfully');
    }

    public function destroy_gallery($id,$pid)
    {
        DB::table('tbl_property_gallery')->where('id', $id)->delete();
        return redirect()->to('/property/edit/'.$pid)->with('success','Record Deleted successfully');
    }

    public function destroy_unit_data($id,$pid)
    {
        DB::table('tbl_property_price_list')->where('id', $id)->delete();
        return redirect()->to('/property/edit/'.$pid)->with('success','Record Deleted successfully');
    }

    public function destroy_que_ans_data($id,$pid)
    {
        DB::table('tbl_property_que_ans')->where('id', $id)->delete();
        return redirect()->to('/property/edit/'.$pid)->with('success','Record Deleted successfully');
    }
    public function destroy_site_plan_data($id,$pid)
    {
        DB::table('tbl_property_site_plan')->where('id', $id)->delete();
        return redirect()->to('/property/edit/'.$pid)->with('success','Record Deleted successfully');
    }
    
    
    public function updateGalleryAlt(Request $request)
    {
        $id = $request->ID;
        $img_alt = $request->img_alt;
    
        if ($id) {
            $updated = DB::table('tbl_property_gallery')
                ->where('id', $id)
                ->update([
                    'img_alt' => $img_alt
                ]);
   
            if ($updated) {
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        }
    
        return response()->json(['success' => false]);
    }
    
    
    public function updateFloorPlanData(Request $request)
    {
        $id = $request->ID;
        $title = $request->title;
        $img_alt = $request->img_alt;
    
        if ($id) {
            $updated = DB::table('tbl_property_site_plan')
                ->where('id', $id)
                ->update([
                    'title' => $title,
                    'img_alt' => $img_alt
                ]);
                
              //  return $request;
    
            if ($updated) {
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        }
    
        return response()->json(['success' => false]);
    }


}
