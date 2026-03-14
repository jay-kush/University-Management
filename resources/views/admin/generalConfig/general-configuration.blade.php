@extends('layouts.backend.app')

@section('meta')
    <title>General Configuration | Admin</title>
@endsection

@section('css')
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">General Configuration</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                <li class="breadcrumb-item active">Website Configuration</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">

                    <form class="custom-form needs-validation" method="post"
                        action="{{ route('general-configuration.update', $data->id) }}" enctype="multipart/form-data"
                        novalidate>
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $data['id'] }}">
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">General Settings</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Site Name <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="site_name"
                                                        class="form-control" placeholder="Enter Your Website Name..."
                                                        value="{{ $data->site_name }}" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Site Email Id: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="email" id="name" name="site_email"
                                                        class="form-control" placeholder="Enter Your Website Slogan..."
                                                        value="{{ $data->site_email }}" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- <div class="card-footer"></div> -->
                                </div>
                                <!-- end card -->

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Contact Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Email Id:</label>
                                                    <input type="email" id="name" name="email" class="form-control"
                                                        placeholder="Enter Your Website Name..."
                                                        value="{{ $data->email }}" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Contact Number:</label>
                                                    <input type="text" id="name" name="mobile" class="form-control"
                                                        placeholder="Enter Your Website Name..."
                                                        value="{{ $data->mobile }}" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Address:</label>
                                                    <textarea id="name" name="address" class="form-control" placeholder="Enter Your Website Name...">{{ $data->address }}</textarea>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->
                            </div>

                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Logo</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12l">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Logo:</label>
                                                    <input type="file" id="input-file-now" name="logo"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/setting/' . $data->logo) }}" />
                                                    <input type="hidden" name="hidden_logo" value="{{ $data->logo }}">
                                                    <small class="text-muted"><b>Example::</b> image size - 500x500
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->
                            </div>

                            <div class="col-lg-12">
                                <div class="card action-btn text-end">
                                    <div class="card-body p-2">
                                        <button type="submit" class="btn btn-success waves-effect waves-light">Save
                                            Changes</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>

                </div> <!-- end col -->
            </div> <!-- end row -->


        </div>
        <!-- container-fluid -->
    </div>
@endsection
