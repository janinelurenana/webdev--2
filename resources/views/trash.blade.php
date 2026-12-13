@extends('head.main')
@section('content')

    <h1 class="mb-3">Trash</h1>

    <h2 class="mb-3">Users</h2>

    <table class="table">
        <tbody>
            <tr>
                <td>
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <strong>user->name</strong>
                            <small class="text-muted">- deleted 5 minutes ago</small>
                        </div>

                        <div class="d-flex gap-3">
                            <a href="#" class="text-success text-decoration-none">Restore</a>
                            <a href="#" class="text-danger text-decoration-none">Delete Forever</a>
                        </div>

                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <h2 class="mb-3">Blogs</h2>

    <table class="table">
        <tbody>
            <tr>
                <td>
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <strong>blog->title</strong>
                            <small class="text-muted">- deleted 1 hour ago</small>
                        </div>

                        <div class="d-flex gap-3">
                            <a href="#" class="text-success text-decoration-none">Restore</a>
                            <a href="#" class="text-danger text-decoration-none">Delete Forever</a>
                        </div>

                    </div>
                </td>
            </tr>
        </tbody>
    </table>

@endsection