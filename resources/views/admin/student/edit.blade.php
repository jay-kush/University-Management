@extends('layouts.backend.app')

@section('meta')
    <title>Student | Edit</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Edit Student</h4>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">
                    <form action="{{ route('student.update', $student->id) }}" method="POST" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $student['id'] }}">
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Student Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Student Name <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="name"
                                                        value="{{ $student->name }}" class="form-control"
                                                        placeholder="Enter Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Email Id:</label>
                                                    <input type="text" id="email" name="email"
                                                        value="{{ $student->email }}" class="form-control"
                                                        placeholder="Enter Email" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Mobile No:</label>
                                                    <input type="text" id="mobile" name="mobile"
                                                        value="{{ $student->mobile }}" class="form-control"
                                                        placeholder="Enter Mobile" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="gender" class="form-label">Gender:</label>
                                                    <select class="form-select form-control form-control-sm" name="gender">
                                                        <option value="">Select Gender</option>
                                                        <option value="male"
                                                            {{ $student->gender == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female"
                                                            {{ $student->gender == 'female' ? 'selected' : '' }}>Female
                                                        </option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- <div class="card-footer"></div> -->
                                </div>
                                <!-- end card -->

                                <!-- start card -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Agent Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Agent Name <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="agentname"
                                                        class="form-control" value="{{ $student->agentname }}"
                                                        placeholder="Enter Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Mobile No: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="mobile" value="{{ $student->agentmobile }}"
                                                        name="agentmobile" class="form-control" placeholder="Enter Mobile"
                                                        required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                                <!-- start card -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="country" class="form-label">Country:</label>
                                                    <select class="form-select form-control form-control-sm"
                                                        name="country_id" id="countries">
                                                        {{-- <option value="">Select Country</option> --}}
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country->id }}"
                                                                @if ($student->country_id == $country->id) selected @endif>
                                                                {{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="university" class="form-label">University:</label>
                                                    <select class="form-select form-control form-control-sm"
                                                        name="university_id" id="universities">
                                                        {{-- <option value="">Select University</option> --}}
                                                        @foreach ($universities as $university)
                                                            <option value="{{ $university->id }}"
                                                                @if ($student->university_id == $university->id) selected @endif>
                                                                {{ $university->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="course" class="form-label">Course:</label>
                                                <select class="form-select form-control form-control-sm" name="course_id"
                                                    id="courses">
                                                    {{-- <option value="">Select Course</option> --}}
                                                    @foreach ($courses as $course)
                                                        <option value="{{ $course->id }}"
                                                            @if ($student->course_id == $course->id) selected @endif>
                                                            {{ $course->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="valid-feedback">Looks good!</div>
                                                <div class="invalid-feedback">This field is required. </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                                <!-- start card -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <h4 class="card-title mb-0">Fees</h4>
                                                </div>
                                            </div>

                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <label class="form-label fw-bold">Total </label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label fw-bold">Received </label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label fw-bold">Balance </label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label fw-bold">Remark </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <h4 class="card-title mb-0">Tution Fees</h4>
                                                </div>
                                            </div>

                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <input type="text" id="ttotal" name="ttotal"
                                                                value="{{ $student->ttotal }}" class="form-control"
                                                                oninput="calculateBalance()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="treceived" name="treceived"
                                                                value="{{ $student->treceived }}" class="form-control"
                                                                oninput="calculateBalance()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="tbalance" name="tbalance"
                                                                value="{{ $student->tbalance }}" class="form-control"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="tremark"
                                                                value="{{ $student->tremark }}" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <h4 class="card-title mb-0">Consulting Fees</h4>
                                                </div>
                                            </div>

                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <input type="text" id="ctotal" name="ctotal"
                                                                value="{{ $student->ctotal }}" class="form-control"
                                                                oninput="calculateBalance1()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="creceived" name="creceived"
                                                                value="{{ $student->creceived }}" class="form-control"
                                                                oninput="calculateBalance1()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="cbalance" name="cbalance"
                                                                value="{{ $student->cbalance }}" class="form-control"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="cremark"
                                                                value="{{ $student->cremark }}" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <h4 class="card-title mb-0">One-time Fees</h4>
                                                </div>
                                            </div>

                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <input type="text" id="ototal" name="ototal"
                                                                value="{{ $student->ototal }}" class="form-control"
                                                                oninput="calculateBalance2()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="oreceived" name="oreceived"
                                                                value="{{ $student->oreceived }}" class="form-control"
                                                                oninput="calculateBalance2()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="obalance" name="obalance"
                                                                value="{{ $student->obalance }}" class="form-control"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="oremark"
                                                                value="{{ $student->oremark }}" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                                <!-- start card -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Visa Status
                                                        :</label>
                                                    <div class="form-group">
                                                        <select class="form-select form-control form-control-sm"
                                                            name="visa" id="visa">
                                                            <option value="">Select Status</option>
                                                            <option value="self"
                                                                {{ $student->visa == 'self' ? 'selected' : '' }}>Self
                                                            </option>
                                                            <option value="psp"
                                                                {{ $student->visa == 'psp' ? 'selected' : '' }}>PSP
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 mt-4 form-group" id="psp-options"
                                                style="display: {{ $student->visa == 'psp' ? 'block' : 'none' }};">
                                                <select class="form-select form-control form-control-sm" name="psp_status"
                                                    id="psp_status">
                                                    <option value="">Select PSP Status</option>
                                                    <option value="not"
                                                        {{ $student->psp_status == 'not' ? 'selected' : '' }}>Not
                                                        Submitted</option>
                                                    <option value="submitted"
                                                        {{ $student->psp_status == 'submitted' ? 'selected' : '' }}>
                                                        Submitted</option>
                                                    <option value="approved"
                                                        {{ $student->psp_status == 'approved' ? 'selected' : '' }}>
                                                        Approved</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 mt-3" id="date-field"
                                                style="display: {{ in_array($student->psp_status, ['submitted', 'approved']) ? 'block' : 'none' }};">
                                                <label for="status_date">Select Date</label>
                                                <input type="date" class="form-control" name="status_date"
                                                    id="status_date" value="{{ $student->status_date }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                            </div>


                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Upload Documents</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Photo:</label>
                                                    <input type="file" id="input-file-now" name="photo"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/photo/' . $student->photo) }}" />
                                                    <input type="hidden" name="hidden_photo"
                                                        value="{{ $student->photo }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="photo1" class="form-group"
                                                        value="yes" {{ $student->photo1 == 'yes' ? 'checked' : '' }}>
                                                    Yes &nbsp;
                                                    <input type="radio" name="photo1" class="form-group"
                                                        value="no" {{ $student->photo1 == 'no' ? 'checked' : '' }}> No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/photo') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Aadhaar/Passport:</label>
                                                    <input type="file" id="input-file-now" name="aadhaar"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/aadhaar/' . $student->aadhaar) }}" />
                                                    <input type="hidden" name="hidden_aadhaar"
                                                        value="{{ $student->aadhaar }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="aadhaar1" class="form-group"
                                                        value="yes" {{ $student->aadhaar1 == 'yes' ? 'checked' : '' }}>
                                                    Yes &nbsp;
                                                    <input type="radio" name="aadhaar1" class="form-group"
                                                        value="no" {{ $student->aadhaar1 == 'no' ? 'checked' : '' }}>
                                                    No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/aadhaar') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">12th Marksheet:</label>
                                                    <input type="file" id="input-file-now" name="marksheet"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/marksheet/' . $student->marksheet) }}" />
                                                    <input type="hidden" name="hidden_marksheet"
                                                        value="{{ $student->marksheet }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="marksheet1" class="form-group"
                                                        value="yes"
                                                        {{ $student->marksheet1 == 'yes' ? 'checked' : '' }}> Yes &nbsp;
                                                    <input type="radio" name="marksheet1" class="form-group"
                                                        value="no"
                                                        {{ $student->marksheet1 == 'no' ? 'checked' : '' }}> No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/marksheet') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">NEET Certificate:</label>
                                                    <input type="file" id="input-file-now" name="neet"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/neet/' . $student->neet) }}" />
                                                    <input type="hidden" name="hidden_neet"
                                                        value="{{ $student->neet }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="neet1" class="form-group"
                                                        value="yes" {{ $student->neet1 == 'yes' ? 'checked' : '' }}>
                                                    Yes &nbsp;
                                                    <input type="radio" name="neet1" class="form-group"
                                                        value="no" {{ $student->neet1 == 'no' ? 'checked' : '' }}> No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/neet') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Invitation Certificate:</label>
                                                    <input type="file" id="input-file-now" name="invitation"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/invitation/' . $student->invitation) }}" />
                                                    <input type="hidden" name="hidden_invitation"
                                                        value="{{ $student->invitation }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="invitation1" class="form-group"
                                                        value="yes"
                                                        {{ $student->invitation1 == 'yes' ? 'checked' : '' }}> Yes &nbsp;
                                                    <input type="radio" name="invitation1" class="form-group"
                                                        value="no"
                                                        {{ $student->invitation1 == 'no' ? 'checked' : '' }}> No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/invitation') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Other Certificate:</label>
                                                    <input type="file" id="input-file-now" name="other"
                                                        class="dropify"
                                                        data-default-file="{{ asset('storage/other/' . $student->other) }}" />
                                                    <input type="hidden" name="hidden_other"
                                                        value="{{ $student->other }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="other1" class="form-group"
                                                        value="yes" {{ $student->other1 == 'yes' ? 'checked' : '' }}>
                                                    Yes &nbsp;
                                                    <input type="radio" name="other1" class="form-group"
                                                        value="no" {{ $student->other1 == 'no' ? 'checked' : '' }}> No
                                                </div>
                                                <div class="form-group mt-4">
                                                    <a href="{{ url('download/' . $student->id . '/other') }}"
                                                        class="btn btn-primary">Download</a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>



                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card action-btn text-end">
                                <div class="card-body p-2">
                                    <button type="reset" class="btn btn-warning waves-effect waves-light">Clear</button>
                                    <button type="submit" class="btn btn-success m-0">Submit</button>
                                </div>
                            </div>
                        </div>
                </div>
                </form>
            </div> <!-- end col -->
        </div> <!-- end row -->


    </div>
@endsection


@section('script')
    <script>
        $('#countries').on('change', function() {
            var countryId = $(this).val();

            // Clear the university dropdown
            $('#universities').empty().append('<option value="">Select University</option>');

            $.ajax({
                type: 'GET',
                url: '{{ url('/get-universities') }}/' + countryId, // Laravel route
                //data: { country_id: countryId },
                success: function(response) {
                    if (response.success) {
                        // Populate the university dropdown with response data
                        $.each(response.universities, function(index, university) {
                            $('#universities').append('<option value="' + university.id + '">' +
                                university.name + '</option>');
                        });
                    } else {
                        alert('An error occurred');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        $('#universities').on('change', function() {
            var universityId = $(this).val();

            // Clear the university dropdown
            $('#courses').empty().append('<option value="">Select Course</option>');

            $.ajax({
                type: 'GET',
                url: '{{ url('/get-courses') }}/' + universityId, // Laravel route
                //data: { country_id: countryId },
                success: function(response) {
                    if (response.success) {
                        // Populate the university dropdown with response data
                        $.each(response.courses, function(index, course) {
                            $('#courses').append('<option value="' + course.id + '">' + course
                                .name + '</option>');
                        });
                    } else {
                        alert('An error occurred');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    </script>

    {{-- autoshow balance --}}

    <script>
        function calculateBalance() {
            const oTotal = parseFloat(document.getElementById('ttotal').value) || 0;
            const oReceived = parseFloat(document.getElementById('treceived').value) || 0;
            const oBalance = oTotal - oReceived;

            document.getElementById('tbalance').value = oBalance.toFixed(2);
        }

        function calculateBalance1() {
            const oTotal = parseFloat(document.getElementById('ctotal').value) || 0;
            const oReceived = parseFloat(document.getElementById('creceived').value) || 0;
            const oBalance = oTotal - oReceived;

            document.getElementById('cbalance').value = oBalance.toFixed(2);
        }

        function calculateBalance2() {
            const oTotal = parseFloat(document.getElementById('ototal').value) || 0;
            const oReceived = parseFloat(document.getElementById('oreceived').value) || 0;
            const oBalance = oTotal - oReceived;

            document.getElementById('obalance').value = oBalance.toFixed(2);
        }
    </script>

    {{-- visa status --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const visaSelect = document.getElementById("visa");
            const pspOptions = document.getElementById("psp-options");
            const pspStatus = document.getElementById("psp_status");
            const dateField = document.getElementById("date-field");

            visaSelect.addEventListener("change", function() {
                if (this.value === "psp") {
                    pspOptions.style.display = "block";
                } else {
                    pspOptions.style.display = "none";
                    dateField.style.display = "none";
                    pspStatus.value = ""; // Reset PSP
                    document.getElementById("status_date").value = "";
                }
            });

            pspStatus.addEventListener("change", function() {
                if (this.value === "submitted" || this.value === "approved") {
                    dateField.style.display = "block";
                } else {
                    dateField.style.display = "none";
                }
            });
        });
    </script>
@endsection
