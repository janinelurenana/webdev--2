@extends('head.main')
@section('content')

    <div class="row">
        <div class="col">
            <div class="mb-3">
                <h1>Create blog</h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('blog/store') }}">
                @csrf

                <div class="mb-3">
                    <label for="user_id" class="form-label">Author</label>
                    <select class="form-select" id="user_id" name="user_id">
                        <option value="">Pumili ng Author</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Body</label>
                    <textarea class="form-control" id="body" name="body" rows="4">{{ old('body') }}</textarea>
                </div>

                <button type="submit" class="btn btn-dark">Publish blog</button>
            </form>
        </div>
    </div>

@endsection