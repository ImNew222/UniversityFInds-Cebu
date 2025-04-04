{{-- resources/views/admin/programs/create.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header">
            Add New Program
        </div>
        <div class="card-body">
            {{-- Point the form to the store route, method is POST --}}
            <form action="{{ route('admin.programs.store') }}" method="POST">

                {{-- Include the form partial --}}
                {{-- Pass an empty program (null) and the schools list --}}
                @include('admin.programs._form', ['program' => null, 'schools' => $schools])

            </form>
        </div>
    </div>
@endsection
