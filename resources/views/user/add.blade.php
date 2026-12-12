
@extends('common.main')

@section('content')
<form class="grid grid-cols-1 gap-5" method="POST" action="{{ route('add') }}">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-md-4">
        <label for="firstName" class="form-label">First name</label>
        <input type="text" class="form-control" id="firstName" name="firstName" required>
    </div>

    <div class="col-md-4">
        <label for="lastName" class="form-label">Last name</label>
        <input type="text" class="form-control" id="lastName" name="lastName" required>
    </div>

    <div class="col-md-4">
        <label for="userName" class="form-label">Username</label>
        <div class="input-group">
            <span class="input-group-text">@</span>
            <input type="text" class="form-control" id="userName" name="userName" required>
        </div>
    </div>

    <div class="col-md-6">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control" id="city" name="city" required>
    </div>

    <div class="col-md-3">
        <label for="zip" class="form-label">Zip</label>
        <input type="text" class="form-control" id="zip" name="zip" required>
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-control" id="status" name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}">{{ $status->display_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" type="submit">Submit form</button>
    </div>
</form>
@endsection
