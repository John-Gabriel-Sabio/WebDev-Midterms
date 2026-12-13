
@extends('common.main')

@section('content')

<div class="container mt-4">

    <h2>Edit Blog</h2>

    <form action="{{ route('blog.update', $blogs->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>

            <select class="form-control" id="user_id" name="user_id" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id', $blogs->user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>

            <input type="text"
                class="form-control"
                id="title"
                name="title"
                value="{{ old('title', $blogs->title) }}"
                required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>

            <textarea class="form-control"
                id="description"
                name="description"
                required>{{ old('description', $blogs->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Body</label>

            <textarea class="form-control"
                id="body"
                name="body"
                rows="5"
                required>{{ old('body', $blogs->body) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Blog
        </button>

        <a href="{{ route('blog.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
