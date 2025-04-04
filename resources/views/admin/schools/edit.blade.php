{{-- resources/views/admin/schools/edit.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header">
            Edit School: {{ $school->name }}
        </div>
        <div class="card-body">
            {{-- Point the form to the update route, enable file uploads, use PUT method --}}
            <form action="{{ route('admin.schools.update', $school->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT') {{-- Specify the PUT method for updates --}}

                {{-- Include the form partial, passing the $school object --}}
                @include('admin.schools._form', ['school' => $school])

            </form>
        </div>
    </div>

    {{-- Optional: Add sections here for managing related Programs/Requirements later --}}
    {{--
     <div class="card mt-4">
         <div class="card-header">Manage Programs for {{ $school->name }}</div>
         <div class="card-body">
              <-- Add Program form or list here -->
         </div>
     </div>
     --}}
@endsection
