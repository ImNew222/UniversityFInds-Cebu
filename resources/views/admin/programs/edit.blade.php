{{-- resources/views/admin/programs/edit.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header">
            Edit Program: {{ $program->name }}
        </div>
        <div class="card-body">
            {{-- Point the form to the update route, use POST method but spoof PUT --}}
            <form action="{{ route('admin.programs.update', $program->id) }}" method="POST">

                {{-- Include the form partial (_form.blade.php should already exist) --}}
                {{-- Pass the specific program and the schools list --}}
                @include('admin.programs._form', ['program' => $program, 'schools' => $schools])

            </form>
        </div>
    </div>
@endsection
