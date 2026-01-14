<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Requests\ParketStoreRequest;
use App\Http\Requests\ParketUpdateRequest;
use App\Models\User;
use App\Models\Parket;
use App\Models\Zaliha;
use App\Models\Porudzbina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    // USERS
    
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

    // PARKETS
    
    public function parkets_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $parkets = Parket::all();
        return view('admin.parkets_index', ['parkets' => $parkets]);
    }

    public function parkets_create(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        return view('admin.parkets_create');
    }

    public function parkets_store(ParketStoreRequest $request): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        Parket::create($request->validated());
        return redirect()->route('admin_parkets');
    }

    public function parkets_edit(Request $request, Parket $parket): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        return view('admin.parkets_edit', ['parket' => $parket]);
    }

    public function parkets_update(ParketUpdateRequest $request, Parket $parket): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $parket->update($request->validated());
        return redirect()->route('admin_parkets');
    }

    public function parkets_destroy(Request $request, Parket $parket): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        Zaliha::where('parket_id', $parket->id)->delete();
        $parket->delete();
        return redirect()->route('admin_parkets');
    }

    // ZALIHAS
    
    public function zalihas_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $zalihas = Zaliha::with('parket')->get();
        return view('admin.zalihas_index', ['zalihas' => $zalihas]);
    }

    // PORUDZBINAS
    
    public function porudzbinas_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $porudzbinas = Porudzbina::with('zaliha', 'kupac', 'vozac')->get();
        return view('admin.porudzbinas_index', ['porudzbinas' => $porudzbinas]);
    }
}
