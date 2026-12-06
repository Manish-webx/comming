@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Department List</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Departments</a></li>
                        <li class="breadcrumb-item active">List</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ route('departments.create') }}"> Add</a>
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
                                    <th>Sr.No</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>


                            <tbody>
                                @php $i=0; @endphp
                                @foreach ($departments as $department)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->slug }}</td>
                                        <td>{{ $department->created_at }}</td>
                                        <td>

                                            <form action="{{ route('departments.destroy', $department->id) }}"
                                                method="POST">

                                                {{-- <a class="btn btn-success btn-sm" href="{{ route('departments.show',$department->id) }}">Show</a> --}}
                                                <a href="{{ route('departments.edit', $department->id) }}">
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
