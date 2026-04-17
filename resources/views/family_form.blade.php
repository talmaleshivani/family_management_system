@extends('layouts.default')

@section('title', 'Family Form')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="store-url" content="{{ route('family.store') }}">

<style>
    body {
        background: #f4f6f9;
    }

    .form-wrapper {
        max-height: 85vh;
        overflow-y: auto;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    input, select, textarea {
        border-radius: 8px !important;
    }

    .left-panel {
       background: url("{{ asset('images/family-photo.jpg') }}") no-repeat center;
        background-size: cover;
        min-height: 100%;
        position: relative;
    }

    .left-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
    }

    .left-content {
        position: relative;
        color: white;
        padding: 30px;
    }
</style>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="text-center mb-4 text-dark">
        <h2 class="fw-bold">👨‍👩‍👧‍👦 Family Information Form</h2>
        <p class="text-muted">Fill all details carefully</p>
    </div>

    <!-- MAIN CARD -->
    <div class="row shadow-lg rounded overflow-hidden bg-white">

        <!-- LEFT SIDE IMAGE -->
        <div class="col-md-5 d-none d-md-block p-0">
            <div class="left-panel">
                <div class="left-overlay"></div>

                <div class="left-content">
                    <h2 class="fw-bold">Family Management</h2>
                    <p>Store and manage your family records easily with structured data system.</p>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE FORM -->
        <div class="col-md-7 p-4">

            <div class="form-wrapper">

                <form id="familyForm" enctype="multipart/form-data">

                    <!-- ================= FAMILY HEAD ================= -->
                    <div class="card border-0 mb-4 shadow-sm">

                        <div class="card-header text-white fw-semibold"
                            style="background: linear-gradient(135deg, #4e73df, #224abe);">
                            Family Head Details
                        </div>

                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="required-label">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter name">
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">Surname</label>
                                    <input type="text" name="surname" class="form-control" placeholder="Enter surname">
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">Birthdate</label>
                                    <input type="date" name="birthdate" id="birthdate" class="form-control">
                                    <small class="text-danger" id="ageError"></small>
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">Mobile</label>
                                    <input type="text" name="mobile" class="form-control" placeholder="10 digit mobile">
                                </div>

                                <div class="col-md-12">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" placeholder="Enter address"></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">State</label>
                                    <select name="state" id="state" class="form-select">
                                        <option value="">Select State</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Gujarat">Gujarat</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">City</label>
                                    <select name="city" id="city" class="form-select">
                                        <option value="">Select City</option>
                                        <option value="Pune" data-state="Maharashtra">Pune</option>
                                        <option value="Mumbai" data-state="Maharashtra">Mumbai</option>
                                        <option value="Nagpur" data-state="Maharashtra">Nagpur</option>
                                        <option value="Ahmedabad" data-state="Gujarat">Ahmedabad</option>
                                        <option value="Surat" data-state="Gujarat">Surat</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="required-label">Pincode</label>
                                    <input type="text" name="pincode" class="form-control" placeholder="6 digit pincode">
                                </div>

                                <div class="col-md-6">
                                    <label>Marital Status</label>
                                    <select name="marital_status" id="marital_status" class="form-select">
                                        <option value="unmarried">Unmarried</option>
                                        <option value="married">Married</option>
                                    </select>
                                </div>

                                <div class="col-md-6 d-none" id="weddingDiv">
                                    <label>Wedding Date</label>
                                    <input type="date" name="wedding_date" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label>Hobbies</label>
                                    <div id="hobbyContainer">
                                        <input type="text" name="hobbies[]" class="form-control mb-2" placeholder="Enter hobby">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="addHobby()">
                                        + Add Hobby
                                    </button>
                                </div>

                                <div class="col-md-6">
                                    <label>Photo</label>
                                    <input type="file" name="photo" class="form-control">
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- ================= FAMILY MEMBERS ================= -->
                    <div class="card border-0 mb-4 shadow-sm">

                        <div class="card-header text-white"
                            style="background: linear-gradient(135deg, #1cc88a, #13855c);">
                            Family Members
                        </div>

                        <div class="card-body">

                            <div id="membersContainer"></div>

                            <button type="button" class="btn btn-outline-primary" onclick="addMember()">
                                + Add Member
                            </button>

                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <button class="btn w-100 text-white fw-bold"
                        style="background: linear-gradient(135deg, #f6c23e, #dda20a);">
                        Submit Family Data
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/family_form.js') }}"></script>
@endpush