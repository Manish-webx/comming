@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Blog</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Blog</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('blog/listing') }}">Back</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- end row -->

        <div class="row">
            <div class="col-12">
                <div class="card m-b-20">
                    <div class="card-body">
                        @include('sweetalert::alert')
                        <form name="permissions" action={{ url('blog/update/'.$result->id) }} method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Category</label>
                            <div class="col-sm-10">
                                <select name="category_id" class="form-control">
                                    <option value=""> -- select -- </option>
                                    @foreach ($category as $key)
                                    <option value="{{$key->id}}"  {{ $result->status==$key->id ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <span class="help-block">{{$errors->first('category_id')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Title</label>
                            <div class="col-sm-10">
                                <input type="text" name="title" class="form-control" value="{{$result->title}}" autocomplete="off" >
                                @error('title')
                                <span class="help-block">{{$errors->first('title')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">URL Slug</label>
                            <div class="col-sm-10">
                                <input type="text" name="slug" class="form-control" value="{{$result->slug}}" autocomplete="off" >
                                @error('slug')
                                <span class="help-block">{{$errors->first('slug')}}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" name="image" class="form-control" autocomplete="off">
                                <input type="hidden" name="old_img" value="{{ $result->image }}">
                                <img src="{{ url('uploads/blog/'.$result->image) }}" width="100">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image Alt</label>
                            <div class="col-sm-10">
                                <input type="text" name="img_alt" class="form-control" value="{{$result->img_alt}}" autocomplete="off" >
                                @error('img_alt')
                                <span class="help-block">{{$errors->first('img_alt')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Description</label>
                                <div class="col-sm-10">
                                    <textarea name="description" class="form-control">{{$result->description}}</textarea>
                                    @error('description')
                                    <span class="help-block">{{$errors->first('description')}}</span>
                                    @enderror
                                </div>
                        </div>
                        @php
                            $tags = (!empty($result->tags))?explode(',', $result->tags):array();
                        @endphp
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Tags</label>
                            <div class="col-sm-10">
                                <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addTags" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered inputLocationAdvantageBox">
                                    @foreach ($tags as $key)
                                    <tr>
                                        <td><input type="text" name="tags[]" class="form-control" autocomplete="off" placeholder="tags" value="{{$key}}" required></td>
                                        <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                    </tr> 
                                    @endforeach 
                                </table>
                            </div>
                            @error('location_advantage')
                            <span class="help-block">{{$errors->first('tags')}}</span>
                             @enderror
                        </div>
                        
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="status">
                                    <option value="1" {{ $result->status=='1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $result->status=='0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-outline-success btn-lg">Submit</button>
                        </div>
                    </form>

                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->




    </div> <!-- container-fluid -->

@endsection
