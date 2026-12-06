@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Events</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Events</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('banner/listing') }}">Back</a>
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
                        <form name="permissions" action={{ url('banner/store') }} method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label event_type">Event Type</label>
                            <div class="col-sm-10">
                                <select  class="form-control event_type" name="type">
                                    <option value="image">Image</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row image_row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" name="image" class="form-control" autocomplete="off">
                                @error('image')
                                <span class="help-block">{{$errors->first('image')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row image_row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image Alt</label>
                            <div class="col-sm-10">
                                <input type="text" name="img_alt" class="form-control" autocomplete="off">
                                @error('img_alt')
                                <span class="help-block">{{$errors->first('img_alt')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row video_row" style="display:none;">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Youtube URL</label>
                            <div class="col-sm-10">
                                <input type="text" name="video_url" class="form-control" value="{{old('video_url')}}" autocomplete="off">
                                @error('sequence')
                                <span class="help-block">{{$errors->first('video_url')}}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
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
