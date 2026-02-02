<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::where('user_type', 'pending')
                ->orderByDesc('created_at')
                ->get(),
            'counts' => [
                'pending' => User::where('user_type', 'pending')->count(),
                'user' => User::where('user_type', 'user')->count(),
                'admin' => User::where('user_type', 'admin')->count(),
            ],
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'types' => ['pending', 'user', 'admin'],
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'user_type' => ['required', 'in:pending,user,admin'],
        ]);

        $user->update([
            'user_type' => $data['user_type'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }
}
