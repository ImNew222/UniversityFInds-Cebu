{{-- resources/views/admin/requirements/edit.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            Edit Requirement: {{ $requirement->name }}
        </div>
        <div class="card-body">
            {{-- Point the form to the update route, use POST method but spoof PUT --}}
            <form action="{{ route('admin.requirements.update', $requirement->id) }}" method="POST">

                {{-- Include the form partial --}}
                {{-- It will automatically pre-fill based on the $requirement object --}}
                @include('admin.requirements._form', [
                    'requirement' => $requirement,
                    'schools' => $schools,
                ])

            </form>
        </div>
    </div>
@endsection
