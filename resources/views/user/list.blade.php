@extends ('common.main')

@section ('content')
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Username</th>
                <th scope="col">City</th>
                <th scope="col">Zip</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr>
                <th scope="row">{{ $user -> id }}</th>
                    <td>{{ $user -> firstName }}</td>
                    <td>{{ $user -> lastName}}</td>
                    <td>{{ $user -> userName }}</td>
                    <td>{{ $user -> city }}</td>
                    <td>{{ $user -> zip }}</td>
                    <td>{{ $user->statusRecord->display_name }}</td>
            </tr>
            @empty
                <tr>
                    <td colspan="7">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection