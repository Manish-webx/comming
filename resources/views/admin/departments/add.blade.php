@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Departments</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Departments</a></li>
                        <li class="breadcrumb-item "><a href="javascript:void(0);">Add</a></li>
                    </ol>

                </div>
            </div>


        </div>
        <!-- end row -->

        <div class="row">
            <div class="container-fluid col-12">
                <div class="card m-b-20">
                    <div class="card-body">
                        <form name="departments" action={{ route('departments.store') }} method="post">
                            @csrf
                            <div class="form-group row">
                                <label for="example-text-input" class="col-sm-2 col-form-label">NAME</label>
                                <div class="col-sm-10">
                                    <input type="text" name="name" class="form-control">
                                    @error('name')
                                        <span class="help-block">{{ $errors->first('name') }}</span>
                                    @enderror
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
