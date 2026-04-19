@extends('admin.layout.app')

@section('title', 'Test Category')

@section('content')
<div class="container">
    <h2>Test Master List</h2>

    <a href="{{ route('test-master.create') }}" class="btn btn-primary mb-3">Add Test</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Category</th>
                <th>Description</th>
                <th>Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tests as $test)
            <tr>
                <td>{{ $test->test_name }}</td>
                <td>{{ $test->slug}}</td>
                <td>{{ $test->category }}</td>
                <td>{{ $test->description}}</td>
                <td>
                    {{ $test->is_active ? 'Active' : 'Inactive' }}
                </td>
                <td>
                    <div class="row">
                        <div class="col-md-6"> <a href="{{ route('test-master.edit', $test->id) }}"
                                class="btn btn-warning btn-sm">Edit</a>

                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('test-master.destroy', $test->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete?')"
                                    class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection