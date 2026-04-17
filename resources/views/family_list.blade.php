@extends('layouts.default')

@section('title', 'Family List')

@section('content')

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Family List</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Members</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="familyTable">
                    <tr>
                        <td colspan="7">Loading...</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/family_list.js') }}"></script>
@endpush