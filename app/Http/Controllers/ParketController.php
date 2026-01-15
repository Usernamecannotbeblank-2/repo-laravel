<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParketStoreRequest;
use App\Http\Requests\ParketUpdateRequest;
use App\Models\Parket;
use App\Models\Zaliha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParketController extends Controller
{
    public function index(Request $request): View
    {
        $parkets = Parket::all();

        return view('parket.index', [
            'parkets' => $parkets,
        ]);
    }

    public function create(Request $request): View
    {
        return view('parket.create');
    }

    public function store(ParketStoreRequest $request): RedirectResponse
    {
        $parket = Parket::create($request->validated());

        $request->session()->flash('parket.id', $parket->id);

        return redirect()->route('parkets.index');
    }

    public function show(Request $request, Parket $parket): View
    {
        return view('parket.show', [
            'parket' => $parket,
        ]);
    }

    public function edit(Request $request, Parket $parket): View
    {
        return view('parket.edit', [
            'parket' => $parket,
        ]);
    }

    public function update(ParketUpdateRequest $request, Parket $parket): RedirectResponse
    {
        $parket->update($request->validated());

        $request->session()->flash('parket.id', $parket->id);

        return redirect()->route('parkets.index');
    }

    public function destroy(Request $request, Parket $parket): RedirectResponse
    {
        $parket->delete();

        return redirect()->route('parkets.index');
    }

    // ADMIN PARKETS MANAGEMENT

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
}
