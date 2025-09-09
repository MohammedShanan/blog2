@extends('layouts.wrapper-admin', ['title' => 'Layouts'])

@section('content')
    <h2>Layouts</h2>

    <a href="{{ route('admin.layout.create') }}" class="btn btn-primary">Add Layout</a>

    <table class="table table-hover mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Active</th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($layouts as $layout)
                <tr>
                    <td>{{ $layout->id }}</td>
                    <td>{{ $layout->name }}</td>
                    <td>
                        @if ($layout->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td><a href="{{ route('admin.layout.show', $layout->id) }}" class="text-info">Show</a></td>
                    <td><a href="{{ route('admin.layout.edit', $layout->id) }}" class="text-success">Edit</a></td>
                    <td>
                        <form action="{{ route('admin.layout.destroy', $layout->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="border-0 bg-transparent text-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
