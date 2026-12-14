@extends ('common.main')

@section ('content')

<div class="container">
    <h2>Users:</h2>
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container mt-4">

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">

        <li class="nav-item" role="presentation">
            <button class="nav-link active"
                id="home-tab"
                data-bs-toggle="tab"
                data-bs-target="#home-tab-pane"
                type="button"
                role="tab"
                aria-controls="home-tab-pane"
                aria-selected="true">
                Users
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                id="profile-tab"
                data-bs-toggle="tab"
                data-bs-target="#profile-tab-pane"
                type="button"
                role="tab"
                aria-controls="profile-tab-pane"
                aria-selected="false">
                Blogs
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                id="contact-tab"
                data-bs-toggle="tab"
                data-bs-target="#contact-tab-pane"
                type="button"
                role="tab"
                aria-controls="contact-tab-pane"
                aria-selected="false">
                New Blog
            </button>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('trash.index') }}">Trash</a>
        </li>

    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">

        <!-- USERS TAB -->
<div class="tab-pane fade show active p-3"
    id="home-tab-pane"
    role="tabpanel"
    aria-labelledby="home-tab">

    <!-- User Form -->
    <form method="POST" action="{{ route('blog.user.store') }}">
        @csrf

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label for="name" class="form-label">Name</label>
                <input type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    required>
            </div>

            <div class="col-md-5">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="Enter email"
                    required>
            </div>

            <div class="col-md-5">
                <label for="statuses" class="form-label">Status</label>
                <select class="form-control" id="statuses" name="statuses" required>
                    <option value="" selected disabled>Choose Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn-solid theme-primary w-100" type="submit">
                    Save User
                </button>
            </div>

        </div>
    </form>

    <!-- Users Table -->
    <form method="GET" action="{{ route('blog.index') }}" class="mt-3">
        <div class="input-group mb-3">
            <input type="text"
                class="form-control"
                name="q"
                placeholder="Search users by name or email"
                value="{{ request('q') }}">

             <select class="form-select" name="statuses">
                <option value="">All Statuses</option>
                <option value="active" {{ request('statuses') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('statuses') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button class="btn btn-outline-secondary" type="submit">Filter</button>
            <a href="{{ route('blog.index')}}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <table class="table mt-4">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Blogs</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->statuses }}</td>
                    <td>{{ $user->blogs_count }} blogs</td>
                    <td>
                        <a href="{{ route('user.edits', $user->id) }}">Edit</a>
                        <a href="#" class="text-danger"
                           data-bs-toggle="modal"
                           data-bs-target="#deleteDialog"
                           data-action="{{ route('user.destroy', $user->id) }}"
                           data-title="Delete user?"
                           data-message="{{ $user->name }} will be moved to Trash. It can be restored.">Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

        <!-- BLOGS TAB -->
        <div class="tab-pane fade p-3"
            id="profile-tab-pane"
            role="tabpanel"
            aria-labelledby="profile-tab"
            tabindex="0">

            <h3>Blogs</h3>
        <form method="GET" action="{{ route('blog.index') }}" class="mt-3">
        <div class="input-group mb-3">
                <input type="text"
                    class="form-control"
                    name="w"
                    placeholder="Search blogs by title or description"
                    value="{{ request('w') }}">

                <input type="hidden" name="tab" value="blogs">
                <button class="btn btn-outline-secondary" type="submit">Filter</button>
                <a href="{{ route('blog.index')}}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

            <div class="row g-3">
                @forelse ($blogs as $blog)
                <div class="col-md-4">
                <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title">
                        <a href="{{ route('blog.show', $blog->id) }}" class="stretched-link text-decoration-none text-dark">
                            {{ $blog->title }}
                        </a>
                    </h4>
                    <p class="card-subtitle fg-3">By: {{ $blog->user?->name }}</p>
                    <p class="card-subtitle fg-3">{{ $blog->description }}</p>
                    <p class="card-text">{{ $blog->body }}</p>
                <div class="card-footer text-end position-relative" style="text-align: right; z-index: 2;">
                    <a href="{{ route('blog.edit', $blog->id) }}">Edit</a>
                    <a href="#" class="text-danger"
                       data-bs-toggle="modal"
                       data-bs-target="#deleteDialog"
                       data-action="{{ route('blog.destroy', $blog->id) }}"
                       data-title="Delete blog?"
                       data-message="{{ $blog->title }} will be moved to Trash. It can be restored.">Delete</a>
                </div>
                </div>
                </div>
                </div>
                @empty
                    <p>No blogs found.</p>
                @endforelse
            </div>
        </div>

        <!-- NEW BLOG TAB -->
        <div class="tab-pane fade p-3"
            id="contact-tab-pane"
            role="tabpanel"
            aria-labelledby="contact-tab"
            tabindex="0">

        <h4>Create Blog</h4>
            <form method="POST" action="{{ route('blog.store') }}">   
            @csrf
                <div class="col-md-3">
                    <label for="user_id" class="form-label">Author</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="" selected disabled>Choose an Author</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                </div>

                
                <div class="col-md-5">
                    <label for="title" class="form-label">Title</label>
                <div class="input-group has-validation">
                    <input type="text" class="form-control" id="title" name="title" aria-describedby="inputGroupPrepend" required>
                </div>

                
                    <div class="form-field">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" placeholder="Enter blog description..."></textarea>
                    </div>
                    <div class="form-field">
                        <label for="body" class="form-label">Body</label>
                        <textarea class="form-control" id="body" name="body" rows="4" placeholder="Enter blog content..."></textarea>
                    </div>

                    <div class="col-md-2">
                        <button class="btn-solid theme-primary w-100"
                            type="submit">
                            Publish Blog
                        </button>
                    </div>

                </div>
            </form>
        </div>

    </div>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (new URLSearchParams(window.location.search).get('tab') === 'blogs') {
            document.querySelector('#profile-tab').click();
        }
    });
</script>
@endsection