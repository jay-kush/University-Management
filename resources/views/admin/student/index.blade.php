@extends('layouts.backend.app')

@section('meta')
    <title>Student</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">All Students</h4>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">
                    <div class="card border">
                        <div class="card-body">
                            <form action="{{ route('student') }}" method="GET">
                                <div class="row">
                                    <div class="form-group col-lg-3">
                                        <label for="country_id">Country Name</label>
                                        <input type="text" name="country_id" id="country_id" class="form-control"
                                            value="{{ request('country_id') }}">
                                    </div>

                                    <div class="form-group col-lg-3">
                                        <label for="university_id">University Name</label>
                                        <input type="text" name="university_id" id="university_id" class="form-control"
                                            value="{{ request('university_id') }}">
                                    </div>

                                    <div class="form-group col-lg-3">
                                        <label for="name">Student Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ request('name') }}">
                                    </div>

                                    <div class="form-group col-lg-3">
                                        <label for="agentname">Agent Name</label>
                                        <input type="text" name="agentname" id="agentname" class="form-control"
                                            value="{{ request('agentname') }}">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('student') }}" class="btn btn-danger">Reset</a>
                            </form>
                            <table class="table table-bordered dt-responsive nowrap w-100 mt-3">
                                <thead>
                                    <tr>
                                        <th class="col-1">Sr.No.</th>
                                        <th>Student Name</th>
                                        <th>Country Name</th>
                                        <th>University Name</th>
                                        <th>Email</th>
                                        <th>Mobile No</th>
                                        <th>Agent Name</th>
                                        <th>Download</th>
                                        <th class="col-1">Action</th>
                                    </tr>
                                </thead>


                                <tbody>
                                    @foreach ($students as $key => $student)
                                        <tr>
                                            <td>{{ ($students->currentPage() - 1) * $students->perPage() + $key + 1}}</td>
                                            <td class="text-wrap"><a href="{{ 'student/' . $student->id . '/edit' }}"
                                                    style="color: black">{{ $student->name }}</a></td>
                                            <td class="text-wrap">{{ $student->country->name }}</td>
                                            <td class="text-wrap">{{ $student->university->name }}</td>
                                            <td class="text-wrap">{{ $student->email }}</td>
                                            <td class="text-wrap">{{ $student->mobile }}</td>
                                            <td class="text-wrap">{{ $student->agentname }}</td>
                                            <td class="text-wrap"><a
                                                    href="{{ route('download-multiple', ['id' => $student->id, 'fileTypes' => 'aadhaar,photo,marksheet,neet,invitation,other']) }}"
                                                    class="btn btn-success">Download</a></td>
                                            <td class="text-center">
                                                <a href="{{ 'student/' . $student->id . '/edit' }}"
                                                    class="btn btn-soft-info btn-sm waves-effect waves-light"><i
                                                        class="bx bx-pencil font-size-16"></i></a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-soft-danger btn-sm waves-effect waves-light sa-delete"
                                                    title="Delete Brand" data-id="{{ $student->id }}"
                                                    data-link="/admin/student/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Custom Pagination -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    @if ($students->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" tabindex="-1">Previous</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $students->previousPageUrl() }}">Previous</a>
                                        </li>
                                    @endif

                                    @foreach ($students->links()->elements[0] as $page => $url)
                                        <li class="page-item {{ $students->currentPage() === $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    @if ($students->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $students->nextPageUrl() }}">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <a class="page-link">Next</a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div> <!-- end col -->

            </div> <!-- end row -->

        </div>
        <!-- container-fluid -->
    </div>
@endsection
