@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Testimonial</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Testimonial</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('testimonial/listing') }}">Back</a>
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
                        <form action={{route('testimonial.update',$result->id)}} method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Testimonial Type</label>
                            <div class="col-sm-10">
                                <select  class="form-control testType" name="type" required>
                                    <option value="Text" {{ $result->type=='Text' ? 'selected' : '' }}>Text</option>
                                    <option value="Video" {{ $result->type=='Video' ? 'selected' : '' }}>Video</option>
                                </select>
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
                        <div class="form-group row imageBlock" style="display:{{ $result->type=='Video' ? 'none' : '' }}">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" name="image" class="form-control" autocomplete="off">
                                <input type="hidden" name="old_img" value="{{ $result->image }}">
                                <img src="{{ url('uploads/testimonial/'.$result->image) }}" width="100">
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
                            <label for="example-url-input" class="col-sm-2 col-form-label description">{{ $result->type=='Video' ? 'Video URL' : 'Description' }}</label>
                                <div class="col-sm-10">
                                    <textarea name="description" class="form-control">{{$result->description}}</textarea>
                                </div>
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
