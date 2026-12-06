<?php
namespace App\Http\Controllers\front;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Property;
use App\Models\Projectstatus;
use App\Models\Builder;
use App\Models\Amenities;
use App\Models\City;
use App\Models\Location;

class FrontPropertyController extends Controller
{
     public function details($slug)
    {      
        $ProData = DB::table('property as p')
        ->leftJoin('project_status as ps', 'p.property_status', '=', 'ps.id')
        ->leftJoin('city as c', 'p.city', '=', 'c.id')
        ->leftJoin('location as l', 'p.location', '=', 'l.id')
        ->select('p.*', 'ps.title as pro_status','l.title as location_name','c.title as city_name')
        ->where(['p.slug'=>$slug])->first();
        
        if(!$ProData)
        {
            return redirect()->to('/', 301);
        }
        $unitPriceData = DB::table('tbl_property_price_list')->where(['pro_id'=>$ProData->id])->get();
        $sitePlan = DB::table('tbl_property_site_plan')->where(['pro_id'=>$ProData->id])->get();
        return view('front.property.detail')->with(['property'=>$ProData,'unitPrice'=>$unitPriceData,'sitePlan'=>$sitePlan]);
    }



    public function builder_listing()
    {      
        $Builder = Builder::where(['status'=>'1'])->get();
        return view('front.builder-listing')->with(['builder'=>$Builder]);
    }

    public function property_by_category($type)
    {      
        if($type=='shop-cum-office-sco'){ $type='Shop Cum Office - SCO'; }
        $PropertyData = DB::table('property as p')
        ->leftJoin('project_status as ps', 'p.property_status', '=', 'ps.id')
        ->leftJoin('city as c', 'p.city', '=', 'c.id')
        ->leftJoin('location as l', 'p.location', '=', 'l.id')
        ->leftJoin('builders as b', 'p.builder', '=', 'b.id')
        ->select('p.*', 'ps.title as pro_status','l.title as location_name','c.title as city_name','b.title as builder_name')
        ->where(['p.status'=>'1','p.type'=>$type])
        ->orderBy('p.id', 'desc')
        ->paginate(12);
        return view('front.property.listing')->with(['property'=>$PropertyData,'type'=>$type]);
    }
    public function property_search()
    {     
        $whereArray = array();
        if(isset($_GET['q']) && !empty($_GET['q'])){   $whereArray['q'] = $_GET['q'];   }
        if(isset($_GET['type']) && !empty($_GET['type'])){  $whereArray['type'] = $_GET['type'];   }
        if(isset($_GET['builder']) && !empty($_GET['builder'])){  $whereArray['builder'] = $_GET['builder'];   }
        if(isset($_GET['city']) && !empty($_GET['city'])){  $whereArray['city'] = $_GET['city'];   }
        if(isset($_GET['budget']) && !empty($_GET['budget'])){  $whereArray['budget'] = $_GET['budget'];   }
        $PropertyData = DB::table('property as p')
        ->leftJoin('project_status as ps', 'p.property_status', '=', 'ps.id')
        ->leftJoin('city as c', 'p.city', '=', 'c.id')
        ->leftJoin('location as l', 'p.location', '=', 'l.id')
        ->select('p.*', 'ps.title as pro_status','l.title as location_name','c.title as city_name')
        ->where(['p.status'=>'1'])
        ->where(function($query) use ($whereArray){
            if(isset($whereArray['q']) && !empty($whereArray['q'])){ $query->where('p.title', 'LIKE', '%' . $whereArray['q'] . '%'); }
            if(isset($whereArray['type']) && !empty($whereArray['type'])){ $query->where(['p.type'=>$whereArray['type']]);  }
            if(isset($whereArray['builder']) && !empty($whereArray['builder'])){ $query->where(['p.builder'=>$whereArray['builder']]);  }
            if(isset($whereArray['city']) && !empty($whereArray['city'])){ $query->where(['p.city'=>$whereArray['city']]);  }
            if(isset($whereArray['budget']) && !empty($whereArray['budget']))
            {
                $budget = explode("-",$whereArray['budget']);
                $query->whereBetween('p.filter_price', [$budget[0], $budget[1]]);
                //$query->whereBetween('p.filter_price', [$search['min_budget'], $search['max_budget']]);
            }
        })
        ->orderBy('p.id', 'desc')
        ->paginate(12);

        return view('front.property.listing')->with(['property'=>$PropertyData,'type'=>'']);
    }
}
