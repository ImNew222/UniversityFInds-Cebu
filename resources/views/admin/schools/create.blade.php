{{-- resources/views/admin/schools/create.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header">
            Add New School
        </div>
        <div class="card-body">
            {{-- Point the form to the store route, enable file uploads --}}
            <form action="{{ route('admin.schools.store') }}" method="POST" enctype="multipart/form-data">

                {{-- Include the form partial --}}
                @include('admin.schools._form')

            </form>
        </div>
    </div>
@endsection
