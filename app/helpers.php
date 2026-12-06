<?php
use Illuminate\Support\Facades\DB;
function get_page_data($id)
{
    $data = DB::table('pages')->where(['id'=>$id])->first();
    return $data;
}


function get_meta_data($url)
{
    $meta_str = "";
    $meta_data = DB::table('metatag')->where(['url'=>$url])->first();
    if(!empty($meta_data) && isset($meta_data->title))
    {
        $meta_str .= "<title>".$meta_data->title."</title>\r\n";
        $meta_str .= "<meta name='keywords' content='".$meta_data->keyword."'>\n";
        $meta_str .= "<meta name='description' content='".$meta_data->description."'>\n";
        if(empty($meta_data->extra_script)){
        $meta_str .=  '<!-- Start OG Tags -->
        <meta property="og:title" content="'.$meta_data->title.'">
        <meta property="og:site_name" content="Comming Keys">
        <meta property="og:url" content="'.$url.'">
        <meta property="og:description" content="'.$meta_data->description.'">
        <meta property="og:type" content="website">
        <!-- End OG Tags -->';
        }else{
            $meta_str .= $meta_data->extra_script;
        }
    }else{
        $meta_str .= "<title></title>\n";
        $meta_str .= "<meta name='keywords' content=''>\n";
        $meta_str .= "<meta name='description' content=''>\n";
        $meta_str .=  '<!-- Start OG Tags -->
        <meta property="og:title" content="A Realtor that Serves You the Best">
        <meta property="og:site_name" content="Comming Keys">
        <meta property="og:url" content="'.$url.'">
        <meta property="og:description" content="Coming keys ! NexGen Realty Advisors">
        <meta property="og:type" content="website">
        <!-- End OG Tags -->';
    }
    return $meta_str;
}

function getSimilarProperty($city_id,$location_id)
{
    $PropertyData = DB::table('property as p')
    ->leftJoin('project_status as ps', 'p.property_status', '=', 'ps.id')
    ->leftJoin('city as c', 'p.city', '=', 'c.id')
    ->leftJoin('location as l', 'p.location', '=', 'l.id')
    ->select('p.title','p.image','p.img_alt','p.price','p.slug', 'ps.title as pro_status','l.title as location_name','c.title as city_name')
    ->where(['p.status'=>'1'])
    ->where(function($query) use ($city_id,$location_id){
        if(!empty($city_id))
        {
            $query->where(['p.city' => $city_id]);
        }
        if(!empty($location_id))
        {
            //$query->where(['p.location' => $location_id]);
        }
       
    })->inRandomOrder()->limit(6)->get();
    return $PropertyData;
}

function get_property_images($id)
{
    $data = DB::table('tbl_property_gallery')->where(['pro_id'=>$id])->get();
    return $data;
}

function get_property_price_table($id)
{
    $data = DB::table('tbl_property_price_list')->where(['pro_id'=>$id])->get();
    return $data;
}

function get_property_builders($id)
{
    $data = DB::table('builders')->where(['id'=>$id])->first();
    return $data;
}

function get_property_que_ans($id)
{
    $data = DB::table('tbl_property_que_ans')->where(['pro_id'=>$id])->get();
    return $data;
}

function get_property_amenities($id)
{
    if(!empty($id)){
        $ids =$id;
    }else{
        $ids = array();
    }
    $data = DB::table('amenities')->whereIn('id',$ids)->get();
    return $data;
}


function getYoutubeThumb($link)
{
    return $thumbnail="http://img.youtube.com/vi/".getYoutubeIdFromUrl($link)."/sddefault.jpg";
}

function getYoutubeIdFromUrl($url) {
    $parts = parse_url($url);
    if(isset($parts['query'])){
        parse_str($parts['query'], $qs);
        if(isset($qs['v'])){
            return $qs['v'];
        }else if(isset($qs['vi'])){
            return $qs['vi'];
        }
    }
    if(isset($parts['path'])){
        $path = explode('/', trim($parts['path'], '/'));
        return $path[count($path)-1];
    }
    return false;
}

function get_city()
{
    $data = DB::table('city')->select('id', 'title')->where(['status'=>'1'])->get();
    return $data;
}
function get_location_by_city($city_id)
{
    $data = DB::table('location')->select('id', 'title','slug',DB::raw("(SELECT count(property.id) from property where property.location = location.id ) as total_property "))->where(['status'=>'1','city_id'=>$city_id])->get();
    return $data;
}


function get_budget_filter()
{
    $budget = array();
    $budget[] = ['min_val' => '5000000', 'min_lebel'=>'50 Lakh','max_val' => '10000000', 'max_lebel'=>'1 Cr'];
    $budget[] = ['min_val' => '10000000', 'min_lebel'=>'1 Cr','max_val' => '30000000', 'max_lebel'=>'3 Cr'];
    $budget[] = ['min_val' => '30000000', 'min_lebel'=>'3 Cr','max_val' => '50000000', 'max_lebel'=>'5 Cr'];
    $budget[] = ['min_val' => '50000000', 'min_lebel'=>'5 Cr','max_val' => '70000000', 'max_lebel'=>'7 Cr'];
    $budget[] = ['min_val' => '70000000', 'min_lebel'=>'7 Cr','max_val' => '50000000', 'max_lebel'=>'Above'];
    return $budget;
}

function get_property_type()
{
    $data = DB::table('types')->where(['status'=>'1'])->orderBy('id','asc')->get();
    return $data;
}

function sendToLeadrat($mailData)
{
    $payload = [
        [
            "name" => $mailData->name ?? '',
            "state" => $mailData->state ?? '',
            "city" => $mailData->city ?? '',
            "location" => $mailData->city ?? '',
            "budget" => '',
            "notes" => $mailData->message ?? '',
            "email" => $mailData->email ?? '',
            "countryCode" => '91',
            "mobile" => $mailData->phone ?? '',
            "project" => '',
            "property" => '',
            "leadExpectedBudget" => '',
            "propertyType" => '',
            "submittedDate" => date('d-m-y'),
            "submittedTime" => date('H:i:s'),
            "source" => $mailData->source ?? '',
            "subSource" => '',
            "agencyName" => '',
            "additionalProperties" => [
                "Subject" => $mailData->subject ?? '',
                "UserType" => $mailData->userType ?? ''
            ]
        ]
    ];

    $curl = curl_init();
    $json_payload = json_encode($payload);
    //return $json_payload;
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://connect.leadrat.com/api/v1/integration/Website',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $json_payload, //json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'API-Key: NzNlMWUxZmItODQ1Ni00ZGJkLThmNzItYjA4MDAxZjQ3ZDJh',
            'Content-Type: application/json'
        ],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);

    curl_close($curl);

    return [
        'success' => empty($error),
        'response' => $response,
        'error' => $error
    ];
}