{{-- resources/views/admin/requirements/create.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            Add New Admission Requirement
        </div>
        <div class="card-body">
            {{-- Point the form to the store route --}}
            <form action="{{ route('admin.requirements.store') }}" method="POST">

                {{-- Include the form partial --}}
                {{-- Pass null for requirement, and the schools list --}}
                @include('admin.requirements._form', ['requirement' => null, 'schools' => $schools])

            </form>
        </div>
    </div>
@endsection
