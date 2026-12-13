@extends('head.main')
@section('content')

    <div class="row">
        <div class="col">
            <div class="mb-3">
                <h1>Blogs</h1>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Description</th>
                        <th scope="col">Author</th>
                        <th scope="col">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogs as $blog)
                        <tr>
                            <th scope="row">{{ $blog->title }}</th>
                            <td>{{ $blog->description }}</td>
                            <td>{{ $blog->user->name }}</td>
                            <td>{{ $blog->created_at->format('M j, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No blogs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
