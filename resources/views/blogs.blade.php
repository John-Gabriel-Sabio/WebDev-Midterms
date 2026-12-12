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

    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">

        <!-- USERS TAB -->
        <div class="tab-pane fade show active p-3"
            id="home-tab-pane"
            role="tabpanel"
            aria-labelledby="home-tab"
            tabindex="0">

            <!-- User Form -->
            <form method="POST" action="{{ route('blog.user.store') }}">
            @csrf

                <div class="row g-3 align-items-end">

                    <!-- Name -->
                    <div class="col-md-5">
                        <label for=""
                            class="form-label">
                            Name
                        </label>

                        <input type="text"
                            class="form-control"
                            id="name"
                            value=""
                            name="name"
                            required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-5">
                        <label for="validationCustomUsername"
                            class="form-label">
                            Email
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">@</span>

                            <input type="email"
                                class="form-control"
                                id="email"
                                placeholder="Enter email"
                                value=""
                                name="email"
                                required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            @foreach ($status as $status)
                                <option value="{{ $status->id }}">{{ $status->display_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit -->
                    <div class="col-md-2">
                        <button class="btn-solid theme-primary w-100"
                            type="submit">
                            Save User
                        </button>
                    </div>

                </div>

            </form>

            <!-- Users Table -->
            <table class="table mt-4">

                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Blogs</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($users as $user)    
                    <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->blogs_count }}</td>
                            <td>
                                <a href="#">Edit</a>
                                <a href="#">Delete</a>
                            </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4">No users found.</td>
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
            <div class="row g-3">
                @forelse ($blogs as $blog)
                <div class="col-md-4">
                <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title">{{ $blog->title }}</h4>
                    <p class="card-subtitle fg-3">By: {{ $blog->user->name }}</p>
                    <p class="card-subtitle fg-3">{{  $blog->description }}</p>
                    <p class="card-text">{{ $blog->body }}</p>
                    <a href="#">Edit</a>
                    <a href="#">Delete</a>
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

@endsection
