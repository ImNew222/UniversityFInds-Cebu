{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Dashboard</div>
        <div class="card-body">
            Welcome to the Admin Dashboard, {{ Auth::user()->name }}!
            <hr>

            {{-- School Management Section --}}
            <h4>School Management</h4>
            <p>Manage the list of schools displayed on the public site.</p>
            <div style="margin-bottom: 20px;">
                {{-- Link to view the list --}}
                <a href="{{ route('admin.schools.index') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> View All Schools
                </a>
                {{-- Link to directly add a new one --}}
                <a href="{{ route('admin.schools.create') }}" class="btn btn-success" style="margin-left: 10px;">
                    <i class="fas fa-plus"></i> Add New School
                </a>
            </div>
            <hr>
            {{-- End School Management Section --}}


            {{-- Keep your stats section --}}
            <h4>Statistics</h4>
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
                        <div class="card-header">Total Schools</div>
                        <div class="card-body">
                            <h5 class="card-title" style="font-size: 2rem;">{{ \App\Models\School::count() }}</h5>
                            {{-- You can keep the link inside the card too if you like --}}
                            <p class="card-text">Manage all registered schools.</p>
                            <a href="{{ route('admin.schools.index') }}"
                                style="color: white; text-decoration: underline;">View Schools &rarr;</a>
                        </div>
                    </div>
                </div>
                {{-- Add more stat cards for Programs, Users etc. later --}}
            </div>

        </div>
    </div>
    {{-- Keep your styles --}}
    <style>
        .bg-primary {
            background-color: #007bff !important;
        }

        .text-white {
            color: #fff !important;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-md-4 {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            box-sizing: border-box;
        }

        @media (min-width: 768px) {
            .col-md-4 {
                flex: 0 0 33.333333%;
                max-width: 33.333333%;
            }
        }

        /* Add button styling if not already global */
        .btn {
            display: inline-block;
            font-weight: 400;
            color: #212529;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            text-decoration: none;
            /* Added */
        }

        .btn-primary {
            color: #fff;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-success {
            color: #fff;
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn i {
            margin-right: 5px;
        }

        /* Space between icon and text */
    </style>
    @include('layouts.button')
@endsection
