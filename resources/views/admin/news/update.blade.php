@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">News</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">News</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('news/listing') }}">Back</a>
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
                        <form name="permissions" action={{ url('news/update/'.$result->id) }} method="post" enctype="multipart/form-data">
                        @csrf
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
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" name="image" class="form-control" autocomplete="off">
                                <input type="hidden" name="old_img" value="{{ $result->image }}">
                                <img src="{{ url('uploads/news/'.$result->image) }}" width="100">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">URL</label>
                                <div class="col-sm-10">
                                    <input type="text" name="description" class="form-control" value="{{$result->description}}" autocomplete="off" required>
                                    @error('description')
                                    <span class="help-block">{{$errors->first('description')}}</span>
                                    @enderror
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
