@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Events List</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Events</a></li>
                        <li class="breadcrumb-item active">Index</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('banner/create') }}">Add</a>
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

                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Type</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                    <th>Action</th>

                                </tr>
                            </thead>


                            <tbody>
                                @php $i=0; @endphp
                                @foreach ($result as $key)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ ucfirst($key->type) }}</td>
                                        @if ($key->type === 'image')
                                        <td><img src="{{ url('uploads/banner/'.$key->image) }}" width="100"></td>
                                        @else
                                        <td>{{ $key->video_url }}</td>
                                        @endif
                                        <td>{{ $key->status=='1' ? 'Active' : 'Inactive' }}</td>
                                        <td>
                                            <a href="{{ url('banner/edit/'.$key->id) }}">
                                               <button type="button" class="btn btn-primary btn-sm">Edit</button>
                                            </a>
                                            <a href="{{ url('banner/destroy/'.$key->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are You Sure Want to Delete This')">Delete</a>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->




    </div> <!-- container-fluid -->
@endsection
