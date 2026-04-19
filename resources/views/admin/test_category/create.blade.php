@extends('admin.layout.app')

@section('title', 'Test Category')

@section('content')
<div class="container">
    <h2>Test Master List</h2>

    <a href="{{ route('test-master.create') }}" class="btn btn-primary mb-3">Add Test</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tests as $test)
            <tr>
                <td>{{ $test->test_name }}</td>
                <td>{{ $test->category }}</td>
                <td>
                    {{ $test->is_active ? 'Active' : 'Inactive' }}
                </td>
                <td>
                    <a href="{{ route('test-master.edit', $test->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('test-master.destroy', $test->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $tests->links() }}
</div>
@endsection