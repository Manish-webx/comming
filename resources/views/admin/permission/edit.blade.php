@extends('layouts.master')
@section('content')

<div class="container-fluid">
   <div class="row">
      <div class="col-sm-12">
         <div class="page-title-box">
            <h4 class="page-title">Permission</h4>
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="javascript:void(0);">Permission</a></li>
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
               
               <form method="POST" name="update-data" action="{{route('permissions.update',$data->id)}}">
                  @csrf
                  @method('PATCH')
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Department Id</label>
                    <div class="col-sm-10">
                     <select value="0" class="form-control" name="department_id">
                        <option value="" selected> ---Select Department --- </option>
                        @foreach ($departments as $key)
                            <option value="{{ $key->id }}" {{$data->department_id == $key->id ? 'selected' : ''}}>{{ $key->name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('department_id'))
                        <span class="help-block">
                            <strong>{{ $errors->first('department_id') }}</strong>
                        </span>
                    @endif
                     </div>
                 </div>
                  <div class="form-group row">
                     <label class="col-sm-2 col-form-label">NAME</label>
                     <div class="col-sm-10">
                        <input type="text" name="name" value="{{$data->name}}" class="form-control" >
                        @error('name')
                        <span class="help-block">{{$errors->first('name')}}</span>
                        @enderror
                     </div>
                  </div>
                  <div class="form-group row">
                     <label class="col-sm-2 col-form-label">URL</label>
                     <div class="col-sm-10">
                        <input type="text" name="url" value="{{$data->url}}" class="form-control" >
                     </div>
                  </div>
                  <div class="text-center">
                     <button type="submit" class="btn btn-outline-success btn-lg">Update</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
      <!-- end col -->
   </div>
   <!-- end row -->
</div>
<!-- container-fluid -->
@endsection
















