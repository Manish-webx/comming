<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Blogs;
use App\Models\Category;
use Session;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Services\SlugService;

class BlogsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ItemData = DB::table('blogs')->orderBy('id', 'asc')->get();
        return view('admin.blogs.index')->with("result",$ItemData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $CategoryData = Category::where(['status'=>'1'])->get();
        return view('admin.blogs.create')->with("category",$CategoryData);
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
            'description' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            ]);

            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/blog'), $file_name);
            $ins_data =  blogs::create([
                    'title'=>$request->title,
                    'image'=>$file_name,
                    "category_id"=>$request->category_id,
                    'description'=>$request->description,
                    'meta_title'=>null,
                    'meta_keywords'=>null,
                    'meta_description'=>null,
                    'slug'=> SlugService::createSlug(blogs::class, 'slug', $request->title),
                    'tags'=>(!empty($request->tags))?implode(',',$request->tags):'',
                    'status'=>$request->status,
                    'img_alt'=>$request->img_alt,
                ]);
            return redirect()->to('blog/listing')->with('success','Record Added Successfully !');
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
        $blogsData = blogs::where(['id'=>$id])->first();
        $CategoryData = Category::where(['status'=>'1'])->get();
        return view('admin.blogs.update')->with(["result"=>$blogsData, "category"=>$CategoryData]);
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
        //dd($_FILES); die;
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);
        if($request->hasFile('image')){
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/blog'), $file_name);
        }else{
            $file_name  = $request->old_img;
        }
        blogs::find($id)->update([
                    'title'=>$request->title,
                    'image'=>$file_name,
                    "category_id"=>$request->category_id,
                    'description'=>$request->description,
                    //'meta_title'=>$request->meta_title,
                    //'meta_keywords'=>$request->meta_keywords,
                    //'meta_description'=>$request->meta_description,
                    'tags'=>(!empty($request->tags))?implode(',',$request->tags):'',
                    'slug'=> $request->slug,//SlugService::createSlug(blogs::class, 'slug', $request->title),
                    'status'=>$request->status,
                    'img_alt'=>$request->img_alt,
        ]);

        return redirect()->to('blog/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = blogs::destroy($id);
        return redirect()->to('blog/listing')->with('success','Record Deleted successfully');
    }


}
