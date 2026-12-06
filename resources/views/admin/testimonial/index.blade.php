@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Testimonials List</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Testimonials</a></li>
                        <li class="breadcrumb-item active">Index</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('testimonial/create') }}">Add</a>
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
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>


                            <tbody>
                                @php $i=0; @endphp
                                @foreach ($result as $key)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $key->type }}</td>
                                        <td><img src="{{ url('uploads/testimonial/'.$key->image) }}" width="100"></td>
                                        <td>{{ $key->title }}</td>
                                        <td>{{ $key->status=='1' ? 'Active' : 'Inactive' }}</td>
                                        <td>
                                            <form action="{{ route('testimonial.destroy', $key->id) }}"
                                                method="POST">
                                                <a href="{{ route('testimonial.edit', $key->id) }}">
                                                    <button type="button" class="btn btn-primary btn-sm">Edit</button>
                                                </a>&emsp;
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are You Sure Want to Delete This')">Delete</button>
                                            </form>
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
