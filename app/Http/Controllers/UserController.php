<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:45'],
            'lastName' => ['required', 'string', 'max:255'],
            'userName' => ['required', 'string', 'max:45'],
            'city' => ['required', 'string', 'max:45'],
            'zip' => ['required', 'string', 'max:4'],
            // the dropdown sends a status id; Rule::exists(Status::class, ...) uses
            // whatever table name is set in the Status model
            'status' => ['required', Rule::exists(Status::class, 'id')],
        ]);

        DB::table('user')->insert([
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'userName' => $validated['userName'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'status' => $validated['status'], // the statuses.id chosen in the dropdown
        ]);

        return redirect()->route('user.list');
    }

    public function getAllUsers()
    {
        // with() loads all statuses in one extra query instead of one per user
        $users = User::with('statusRecord')->get();

        return view('user.list', compact('users'));
    }

    public function index()
    {
        // fills the status dropdown from the database
        $statuses = Status::all();

        return view('user.add', compact('statuses'));
    }
}
