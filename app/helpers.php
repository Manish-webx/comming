<?php
use Illuminate\Support\Facades\DB;
function get_page_data($id)
{
    $data = DB::table('pages')->where(['id'=>$id])->first();
    return $data;
}


function seo_clean_text($text)
{
    $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    return trim((string) preg_replace('/\s+/u', ' ', $text));
}

function seo_truncate_words($text, $maxLen)
{
    $text = seo_clean_text($text);
    if (mb_strlen($text, 'UTF-8') <= $maxLen) {
        return $text;
    }
    $slice = mb_substr($text, 0, $maxLen, 'UTF-8');
    $lastSpace = mb_strrpos($slice, ' ', 0, 'UTF-8');
    if ($lastSpace !== false && $lastSpace >= (int) ($maxLen * 0.5)) {
        $slice = mb_substr($slice, 0, $lastSpace, 'UTF-8');
    }
    return rtrim($slice, " ,;:-|-\t\n\r\0\x0B");
}

function seo_fit_title($primary, $brand = 'Coming Keys', $min = 30, $max = 60, $padSuffix = 'Gurgaon Real Estate')
{
    $primary = seo_clean_text($primary);
    $suffix = ' | ' . $brand;
    $candidate = $primary !== '' ? ($primary . $suffix) : ($brand . ' | ' . $padSuffix);

    if (mb_strlen($candidate, 'UTF-8') > $max) {
        $avail = $max - mb_strlen($suffix, 'UTF-8');
        if ($avail >= 12) {
            $candidate = seo_truncate_words($primary, $avail) . $suffix;
        } else {
            $candidate = seo_truncate_words($primary, $max);
        }
    }

    if (mb_strlen($candidate, 'UTF-8') < $min) {
        $expanded = $primary !== ''
            ? ($primary . ' - ' . $padSuffix . $suffix)
            : ($brand . ' | ' . $padSuffix);
        if (mb_strlen($expanded, 'UTF-8') <= $max) {
            $candidate = $expanded;
        } else {
            $avail = $max - mb_strlen($suffix, 'UTF-8');
            $candidate = seo_truncate_words($primary . ' - ' . $padSuffix, $avail) . $suffix;
        }
    }

    if (mb_strlen($candidate, 'UTF-8') > $max) {
        $candidate = seo_truncate_words($candidate, $max);
    }

    return $candidate;
}

function seo_fit_description($primary, $fallbackSuffix, $min = 120, $max = 160)
{
    $desc = seo_clean_text($primary);
    $fallbackSuffix = seo_clean_text($fallbackSuffix);

    if ($desc === '') {
        $desc = $fallbackSuffix;
    } elseif (mb_strlen($desc, 'UTF-8') < $min && $fallbackSuffix !== '') {
        $desc = rtrim($desc, '. ') . '. ' . $fallbackSuffix;
    }

    if (mb_strlen($desc, 'UTF-8') < $min) {
        $extra = ' Explore verified projects, transparent pricing, and zero-brokerage real estate guidance with Coming Keys in Gurgaon.';
        $desc = rtrim($desc, '. ') . '.' . $extra;
    }

    if (mb_strlen($desc, 'UTF-8') > $max) {
        $trimmed = seo_truncate_words($desc, $max - 3);
        if (mb_strlen($trimmed, 'UTF-8') + 3 <= $max) {
            $desc = rtrim($trimmed, '. ') . '...';
        } else {
            $desc = seo_truncate_words($desc, $max);
        }
    }

    return $desc;
}

function seo_default_meta($url, $context = [])
{
    $parsed = parse_url((string) $url);
    $path = '/' . trim($parsed['path'] ?? '/', '/');
    if ($path === '//') {
        $path = '/';
    }
    $query = [];
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $query);
    }
    $pageNum = !empty($query['page']) && (int) $query['page'] > 1 ? (int) $query['page'] : 0;
    $pageTag = $pageNum ? " (Page {$pageNum})" : '';

    // 1. Property detail page (stdClass row with slug)
    $prop = $context['property'] ?? null;
    if (is_object($prop) && isset($prop->slug)) {
        $name = seo_clean_text($prop->title ?? 'Luxury Property');
        $loc = seo_clean_text($prop->location_name ?? '');
        $city = seo_clean_text($prop->city_name ?? '') ?: 'Gurgaon';
        $fullLoc = ($loc !== '' && strcasecmp($loc, $city) !== 0) ? "{$loc}, {$city}" : $city;

        // Title (30-60 chars): project name + location + brand
        $title = "{$name}, {$fullLoc} | Coming Keys";
        if (mb_strlen($title, 'UTF-8') > 60) {
            $title = "{$name}, {$city} | Coming Keys";
        }
        if (mb_strlen($title, 'UTF-8') > 60) {
            $avail = 60 - mb_strlen(", {$city} | Coming Keys", 'UTF-8');
            if ($avail >= 16) {
                $title = seo_truncate_words($name, $avail) . ", {$city} | Coming Keys";
            } else {
                $title = seo_fit_title($name, 'Coming Keys', 30, 60, $city);
            }
        } elseif (mb_strlen($title, 'UTF-8') < 30) {
            $title = seo_fit_title("{$name} in {$fullLoc}", 'Coming Keys', 30, 60, 'Gurgaon Property');
        }

        $details = [];
        if (!empty($prop->type)) {
            $details[] = seo_clean_text($prop->type);
        }
        if (!empty($prop->area)) {
            $details[] = seo_clean_text($prop->area);
        }
        if (!empty($prop->price)) {
            $details[] = 'Price ' . seo_clean_text($prop->price);
        }
        $lead = "Explore {$name} in {$fullLoc}" . (!empty($details) ? ' (' . implode(', ', $details) . ')' : '') . '.';
        $overview = seo_clean_text($prop->short_overview ?? ($prop->overview ?? ''));
        $rawDesc = $overview !== '' ? "{$lead} {$overview}" : $lead;
        $desc = seo_fit_description(
            $rawDesc,
            "Book a site visit, view floor plans, pricing, and RERA details with Coming Keys."
        );

        return ['title' => $title, 'description' => $desc, 'keywords' => "{$name}, {$fullLoc}, Coming Keys, Gurgaon property"];
    }

    // 2. Blog detail page
    $blog = $context['blog'] ?? null;
    if (is_object($blog) && isset($blog->title)) {
        $blogTitle = seo_clean_text($blog->title);
        $title = seo_fit_title($blogTitle, 'Coming Keys', 30, 60, 'Real Estate Blog');
        $rawDesc = seo_clean_text($blog->description ?? '');
        $desc = seo_fit_description(
            $rawDesc,
            "{$blogTitle} - Read Gurgaon real estate insights, market updates, and property buying guides on the Coming Keys blog."
        );

        return ['title' => $title, 'description' => $desc, 'keywords' => "{$blogTitle}, Gurgaon real estate blog, Coming Keys"];
    }

    // 3. Builder detail page
    $builder = $context['builder'] ?? null;
    if (is_object($builder) && isset($builder->title)) {
        $bName = seo_clean_text($builder->title);
        $bLoc = seo_clean_text($builder->location ?? '') ?: 'Delhi NCR';
        $title = seo_fit_title("{$bName} Projects in {$bLoc}{$pageTag}", 'Coming Keys', 30, 60, 'Real Estate Developer');
        $rawDesc = seo_clean_text($builder->description ?? '');
        $desc = seo_fit_description(
            $rawDesc,
            "Explore residential and commercial projects by {$bName} in {$bLoc}{$pageTag} with Coming Keys RERA-registered property advisors."
        );

        return ['title' => $title, 'description' => $desc, 'keywords' => "{$bName}, {$bLoc} properties, Coming Keys"];
    }

    // 4. Property category / search / listing routes
    $type = seo_clean_text($context['type'] ?? '');
    if (strpos($path, '/property/') === 0 || $path === '/property-search' || $path === '/properties') {
        $categoryDefaults = [
            '/property/shop-cum-office-sco' => [
                'title' => 'Shop Cum Office Spaces for Business and Investment',
                'label' => 'Shop Cum Office Spaces for Business and Investment',
            ],
            '/property/residential' => [
                'title' => 'Luxury Apartments for Sale in Gurgaon',
                'label' => 'Luxury Apartments for Sale in Gurgaon',
            ],
            '/property/commercial' => [
                'title' => 'Find the Right Commercial Property for Your Business or Investment',
                'label' => 'Commercial Properties in Gurgaon',
            ],
        ];
        if (isset($categoryDefaults[$path]) && !$pageNum) {
            $title = $categoryDefaults[$path]['title'];
            $label = $categoryDefaults[$path]['label'];
        } else {
            $searchQ = seo_clean_text($query['q'] ?? '');
            if ($type !== '') {
                $label = ucwords($type) . ' Properties in Gurgaon';
            } elseif ($searchQ !== '') {
                $label = ucwords($searchQ) . ' Properties in Gurgaon';
            } else {
                $label = 'Verified Properties in Gurgaon';
            }
            $title = seo_fit_title($label . $pageTag, 'Coming Keys', 30, 60, 'Delhi NCR');
        }
        $desc = seo_fit_description(
            "Browse {$label}{$pageTag} with verified floor plans, RERA details, location highlights, and transparent pricing.",
            'Schedule a site visit with Coming Keys for zero-brokerage guidance.'
        );

        return ['title' => $title, 'description' => $desc, 'keywords' => "{$label}, Coming Keys, Gurgaon real estate"];
    }

    // 5. Blog listing
    if ($path === '/blogs') {
        $searchQ = seo_clean_text($query['q'] ?? '');
        $catId = seo_clean_text($query['category'] ?? '');
        if ($searchQ === '' && $catId === '' && !$pageNum) {
            $title = 'Property Guides and Insights in Gurgaon';
            $prefix = 'Property Guides and Insights in Gurgaon';
        } else {
            $prefix = $searchQ !== '' ? "Real Estate Blogs: {$searchQ}" : ($catId !== '' ? "Property Guides Category {$catId}" : 'Property Guides and Insights in Gurgaon');
            $title = seo_fit_title($prefix . $pageTag, 'Coming Keys', 30, 60, 'Property Insights');
        }
        $desc = seo_fit_description(
            "Read {$prefix}{$pageTag} covering Gurgaon residential launches, commercial investments, RERA guides, and market trends.",
            'Stay updated with Coming Keys property advisors.'
        );

        return ['title' => $title, 'description' => $desc, 'keywords' => 'Gurgaon real estate blog, property news, Coming Keys'];
    }

    // 6. Named static routes
    $staticMap = [
        '/' => [
            'title' => 'Coming Keys | Best Property Consultants in Gurgaon',
            'desc' => 'Coming Keys is a RERA-registered real estate consultancy in Gurgaon offering luxury residential apartments, commercial spaces, SCO plots, and zero brokerage.',
        ],
        '/about-us' => [
            'title' => 'About Coming Keys | Property Advisors in Gurgaon',
            'desc' => 'Learn about RVS Comingkeys Private Limited, a HRERA-registered real estate consultancy in Gurgaon delivering transparent advice and end-to-end buying support.',
        ],
        '/contact-us' => [
            'title' => 'Contact Coming Keys | Real Estate Experts Gurgaon',
            'desc' => 'Get in touch with Coming Keys in Sector 48, Sohna Road, Gurgaon for free property consultations, project comparisons, pricing, and guided site visits.',
        ],
        '/career' => [
            'title' => 'Careers at Coming Keys | Real Estate Jobs Gurgaon',
            'desc' => 'Build your real estate career with Coming Keys in Gurgaon. Explore open roles, growth opportunities, training programs, and apply to join our advisory team.',
        ],
        '/gallery' => [
            'title' => 'Corporate Events & Activations | Coming Keys Gurgaon',
            'desc' => 'View photos and videos from Coming Keys corporate events, developer meets, award ceremonies, and marketing activations across Gurgaon and Delhi NCR.',
        ],
        '/news-events' => [
            'title' => 'CSR & Social Connect Initiatives | Coming Keys',
            'desc' => 'Discover Coming Keys CSR programs, community welfare drives, and social connect initiatives led by RVS Comingkeys Private Limited in Gurgaon.',
        ],
        '/awards-recognition' => [
            'title' => 'Our Industry Recognition and Milestones',
            'desc' => 'Explore industry awards, top channel partner recognitions, and sales milestones achieved by Coming Keys across leading developers in Gurgaon.',
        ],
        '/life-at-coming-key' => [
            'title' => 'Life at Coming Keys | Team & Culture in Gurgaon',
            'desc' => 'Experience the team culture, celebrations, milestones, and collaborative work environment at Coming Keys real estate consultancy in Gurgaon.',
        ],
        '/builder' => [
            'title' => 'Top Real Estate Developers Delhi NCR | Coming Keys',
            'desc' => 'Browse leading real estate builders and developers in Gurgaon and Delhi NCR partnered with Coming Keys for verified residential and commercial projects.',
        ],
        '/privacy-policy' => [
            'title' => 'Privacy Policy | Coming Keys Real Estate Gurgaon',
            'desc' => 'Read the Coming Keys privacy policy explaining how RVS Comingkeys Private Limited collects, uses, stores, and protects visitor and client information.',
        ],
        '/terms-conditions' => [
            'title' => 'Terms & Conditions | Coming Keys Real Estate',
            'desc' => 'Review the terms and conditions governing the use of the Coming Keys website, property listings, consultation services, and real estate information.',
        ],
        '/copyright-policy' => [
            'title' => 'Copyright Policy | Coming Keys Real Estate',
            'desc' => 'Read the copyright and intellectual property policy for Coming Keys website content, project imagery, trademarks, and RVS Comingkeys Private Limited assets.',
        ],
        '/page-not-found' => [
            'title' => 'Page Not Found (404) | Coming Keys Real Estate',
            'desc' => 'The requested page could not be found on Coming Keys. Return to our homepage to explore verified residential and commercial properties in Gurgaon.',
        ],
    ];

    if (isset($staticMap[$path])) {
        $entry = $staticMap[$path];
        return [
            'title' => $entry['title'],
            'description' => seo_fit_description($entry['desc'], 'Explore verified Gurgaon properties with Coming Keys.'),
            'keywords' => 'Coming Keys, Gurgaon real estate, property consultants',
        ];
    }

    // 7. Generic fallback for any other route/query
    $slugText = ucwords(str_replace(['-', '_', '/'], ' ', trim($path, '/')));
    $title = seo_fit_title(($slugText !== '' ? $slugText : 'Real Estate Services') . $pageTag, 'Coming Keys', 30, 60, 'Gurgaon');
    $desc = seo_fit_description(
        "Explore " . ($slugText !== '' ? $slugText : 'verified properties') . "{$pageTag} on Coming Keys, your RERA-registered real estate consultant in Gurgaon.",
        'Get expert advice, pricing details, and guided site visits.'
    );

    return ['title' => $title, 'description' => $desc, 'keywords' => 'Coming Keys, Gurgaon real estate'];
}

function seo_find_metatag($url)
{
    $rawUrl = trim((string) $url);
    $parsed = parse_url($rawUrl);
    $path = '/' . trim($parsed['path'] ?? '', '/');
    if ($path === '//') {
        $path = '/';
    }
    $query = isset($parsed['query']) && $parsed['query'] !== '' ? $parsed['query'] : '';

    $pathVariants = [$path];
    if ($path !== '/') {
        $pathVariants[] = $path . '/';
    }
    if (strpos($path, '/property-detail/') === 0) {
        $alt = '/properties/' . substr($path, strlen('/property-detail/'));
        $pathVariants[] = $alt;
        $pathVariants[] = $alt . '/';
    } elseif (strpos($path, '/properties/') === 0) {
        $alt = '/property-detail/' . substr($path, strlen('/properties/'));
        $pathVariants[] = $alt;
        $pathVariants[] = $alt . '/';
    }
    $pathVariants = array_values(array_unique($pathVariants));

    $hosts = [
        'https://www.comingkeys.com',
        'https://comingkeys.com',
        'http://www.comingkeys.com',
        'http://comingkeys.com',
        '',
    ];

    $candidates = [];
    if ($rawUrl !== '') {
        $candidates[] = $rawUrl;
    }
    if ($query !== '') {
        foreach ($pathVariants as $p) {
            foreach ($hosts as $h) {
                $candidates[] = ($h !== '' ? $h . $p : $p) . '?' . $query;
            }
        }
    }
    foreach ($pathVariants as $p) {
        foreach ($hosts as $h) {
            if ($h !== '') {
                $candidates[] = $h . $p;
            } else {
                $candidates[] = $p;
                if ($p !== '/') {
                    $candidates[] = ltrim($p, '/');
                }
            }
        }
    }
    $candidates = array_values(array_unique(array_filter($candidates, fn($v) => $v !== '')));

    $rows = DB::table('metatag')
        ->whereIn(DB::raw('TRIM(url)'), $candidates)
        ->orderBy('id', 'desc')
        ->get();

    if ($rows->isEmpty()) {
        return null;
    }

    $byUrl = [];
    foreach ($rows as $row) {
        $key = trim((string) $row->url);
        $hasContent = trim((string) ($row->title ?? '')) !== '' || trim((string) ($row->description ?? '')) !== '';
        if (!isset($byUrl[$key]) || ($hasContent && trim((string) ($byUrl[$key]->title ?? '')) === '' && trim((string) ($byUrl[$key]->description ?? '')) === '')) {
            $byUrl[$key] = $row; // newest non-empty row (orderBy id desc) wins
        }
    }

    // Prefer exact query-matching candidate first, then highest-id row with content
    foreach ($candidates as $cand) {
        if (isset($byUrl[$cand])) {
            $r = $byUrl[$cand];
            if (trim((string) ($r->title ?? '')) !== '' || trim((string) ($r->description ?? '')) !== '') {
                return $r;
            }
        }
    }

    return $rows->first();
}

function get_meta_data($url, $context = [])
{
    $meta_str = "";
    $meta_data = null;

    try {
        $meta_data = seo_find_metatag($url);
    } catch (\Throwable $e) {
        $meta_data = null;
    }

    $defaults = seo_default_meta($url, $context);
    $modelTitle = '';
    $modelDesc = '';
    $modelKeywords = '';
    foreach (['property', 'blog'] as $modelKey) {
        $obj = $context[$modelKey] ?? null;
        if (is_object($obj)) {
            if ($modelTitle === '' && !empty($obj->meta_title)) {
                $modelTitle = seo_clean_text($obj->meta_title);
            }
            if ($modelDesc === '' && !empty($obj->meta_description)) {
                $modelDesc = seo_clean_text($obj->meta_description);
            }
            if ($modelKeywords === '' && !empty($obj->meta_keywords)) {
                $modelKeywords = seo_clean_text($obj->meta_keywords);
            }
        }
    }

    $dbTitle = !empty($meta_data->title) ? seo_clean_text($meta_data->title) : '';
    $dbDesc = !empty($meta_data->description) ? seo_clean_text($meta_data->description) : '';
    $dbKeywords = !empty($meta_data->keyword) ? seo_clean_text($meta_data->keyword) : '';

    $finalTitle = $dbTitle !== '' ? $dbTitle : ($modelTitle !== '' ? $modelTitle : $defaults['title']);
    $finalDesc = $dbDesc !== '' ? $dbDesc : ($modelDesc !== '' ? $modelDesc : $defaults['description']);
    $finalKeywords = $dbKeywords !== '' ? $dbKeywords : ($modelKeywords !== '' ? $modelKeywords : $defaults['keywords']);

    $safeTitle = htmlspecialchars($finalTitle, ENT_QUOTES, 'UTF-8');
    $safeDesc = htmlspecialchars($finalDesc, ENT_QUOTES, 'UTF-8');
    $safeKeywords = htmlspecialchars($finalKeywords, ENT_QUOTES, 'UTF-8');
    $safeUrl = htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');

    $meta_str .= "<title>{$safeTitle}</title>\n";
    $meta_str .= "<meta name=\"keywords\" content=\"{$safeKeywords}\">\n";
    $meta_str .= "<meta name=\"description\" content=\"{$safeDesc}\">\n";

    if (!empty($meta_data) && !empty($meta_data->extra_script)) {
        $meta_str .= $meta_data->extra_script;
    } else {
        $meta_str .= "<!-- Start OG Tags -->\n"
            . "<meta property=\"og:title\" content=\"{$safeTitle}\">\n"
            . "<meta property=\"og:site_name\" content=\"Coming Keys\">\n"
            . "<meta property=\"og:url\" content=\"{$safeUrl}\">\n"
            . "<meta property=\"og:description\" content=\"{$safeDesc}\">\n"
            . "<meta property=\"og:type\" content=\"website\">\n"
            . "<!-- End OG Tags -->\n";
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