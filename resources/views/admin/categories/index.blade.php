@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Categories</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="input-group">
            <input type="text" name="category_name" class="form-control" placeholder="New Category">
            <button class="btn btn-primary">Add</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->category_id }}</td>
                <td>{{ $cat->category_name }}</td>
                <td>
                    <form action="{{ route('admin.categories.destroy', $cat->category_id) }}"
                          method="POST" onsubmit="return confirm('Delete this?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
