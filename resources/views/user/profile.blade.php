@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>My Profile</h2>
    <hr>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>First Name</label>
            <input name="firstname" class="form-control" value="{{ auth()->user()->firstname }}">
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input name="lastname" class="form-control" value="{{ auth()->user()->lastname }}">
        </div>

        <button class="btn btn-primary">Save Changes</button>
    </form>

</div>
@endsection
