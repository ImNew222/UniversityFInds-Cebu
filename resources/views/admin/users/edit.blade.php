{{-- resources/views/admin/users/edit.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            Edit User: {{ $user->name }}
        </div>
        <div class="card-body">
            {{-- Point the form to the update route, use POST method but spoof PUT --}}
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">

                {{-- Include the form partial --}}
                @include('admin.users._form', ['user' => $user])

            </form>
        </div>
    </div>
@endsection
