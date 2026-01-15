<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // ADMIN USERS MANAGEMENT

    public function users_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $users = User::all();

        return view('admin.users_index', ['users' => $users]);
    }

    public function users_create(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }

        return view('admin.users_create');
    }

    public function users_store(UserStoreRequest $request): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $validated = $request->validated();
        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()->route('admin_users');
    }

    public function users_edit(Request $request, User $user): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }

        return view('admin.users_edit', ['user' => $user]);
    }

    public function users_update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $validated = $request->validated();
        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }
        $user->update($validated);

        return redirect()->route('admin_users');
    }

    public function users_destroy(Request $request, User $user): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $user->delete();

        return redirect()->route('admin_users');
    }
}
