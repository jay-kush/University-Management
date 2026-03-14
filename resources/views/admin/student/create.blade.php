@extends('layouts.backend.app')

@section('meta')
    <title>Student | New</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">
            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Add New Student</h4>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">

                    <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf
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
                                                    <input type="text" id="name" name="name" class="form-control"
                                                        placeholder="Enter Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Email Id:</label>
                                                    <input type="text" id="email" name="email" class="form-control"
                                                        placeholder="Enter Email" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Mobile No: </label>
                                                    <input type="text" id="mobile" name="mobile" class="form-control"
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
                                                        <option value="male">Male</option>
                                                        <option value="female">Female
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
                                                        class="form-control" placeholder="Enter Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Mobile No: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="mobile" name="agentmobile"
                                                        class="form-control" placeholder="Enter Mobile" required />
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
                                                        <option value="">Select Country</option>
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country->id }}">{{ $country->name }}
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
                                                        <option value="">Select University</option>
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
                                                    <option value="">Select Course</option>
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
                                                                class="form-control" oninput="calculateBalance()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="treceived" name="treceived"
                                                                class="form-control" oninput="calculateBalance()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="tbalance" name="tbalance"
                                                                class="form-control" readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="tremark" class="form-control">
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
                                                                class="form-control" oninput="calculateBalance1()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="creceived" name="creceived"
                                                                class="form-control" oninput="calculateBalance1()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="cbalance" name="cbalance"
                                                                class="form-control" readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="cremark" class="form-control">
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
                                                                class="form-control" oninput="calculateBalance2()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="oreceived" name="oreceived"
                                                                class="form-control" oninput="calculateBalance2()">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="obalance" name="obalance"
                                                                class="form-control" readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" name="oremark" class="form-control">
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
                                                    <label for="name" class="form-label fw-bold">Visa Status :</label>
                                                    <div class="form-group">
                                                        <select class="form-select form-control form-control-sm"
                                                            name="visa" id="visa">
                                                            <option value="">Select Status</option>
                                                            <option value="self">Self</option>
                                                            <option value="psp">PSP</option>
                                                        </select>
                                                    </div>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 mt-4 form-group" id="psp-options"
                                                style="display: none;">
                                                <select class="form-select form-control form-control-sm" name="psp_status"
                                                    id="psp_status">
                                                    <option value="">Select PSP Status</option>
                                                    <option value="not" selected>Not Submitted</option>
                                                    <option value="submitted">Submitted</option>
                                                    <option value="approved">Approved</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 mt-3" id="date-field" style="display: none;">
                                                <label for="status_date">Select Date</label>
                                                <input type="date" class="form-control" name="status_date"
                                                    id="status_date">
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
                                                    <input type="file" id="input-file-now" name="photo" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="photo1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="photo1" class="form-group"
                                                        value="no"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Aadhaar/Passport:</label>
                                                    <input type="file" id="input-file-now" name="aadhaar" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="aadhaar1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="aadhaar1" class="form-group"
                                                        value="no"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">12th Marksheet:</label>
                                                    <input type="file" id="input-file-now" name="marksheet" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="marksheet1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="marksheet1" class="form-group"
                                                        value="no"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">NEET Certificate:</label>
                                                    <input type="file" id="input-file-now" name="neet" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="neet1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="neet1" class="form-group"
                                                        value="no"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Invitation Certificate:</label>
                                                    <input type="file" id="input-file-now" name="invitation" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="invitation1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="invitation1" class="form-group"
                                                        value="no"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Other Forms:</label>
                                                    <input type="file" id="input-file-now" name="other" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Original: </label>
                                                    <input type="radio" name="other1" class="form-group"
                                                        value="yes"> Yes &nbsp;
                                                    <input type="radio" name="other1" class="form-group"
                                                        value="no"> No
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
    <!-- container-fluid -->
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

    {{-- Visa Status --}}
    <script>
        // document.addEventListener('DOMContentLoaded', function() {
        //     const visaSelect = document.getElementById('visa');
        //     const pspOptions = document.getElementById('psp-options');

        //     visaSelect.addEventListener('change', function() {
        //         if (this.value === 'psp') {
        //             pspOptions.style.display = 'block';
        //         } else {
        //             pspOptions.style.display = 'none';
        //         }
        //     });
        // });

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
