@extends('common.main')

@section('content')

<div class="container mt-4">
    <h2>Edit User</h2>

    <form action="{{ route('user.update', $users->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label for="name" class="form-label">Name</label>
                <input type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ $users->name }}"
                    required>
            </div>

            <div class="col-md-5">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ $users->email }}"
                    required>
            </div>

            <div class="col-md-5">
                <label for="statuses" class="form-label">Status</label>
                <select class="form-control" id="statuses" name="statuses" required>
                    <option value="active" {{ $users->statuses == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ $users->statuses == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn-solid theme-primary w-100" type="submit">
                    Update User
                </button>
            </div>

            <div class="col-md-2">

                <button class="btn-solid theme-primary ">
                    <a href="{{ route('blog.index') }}"">
                        Cancel
                    </a>
                </button>
            </div>
        </div>
    </form>
</div>

@endsection