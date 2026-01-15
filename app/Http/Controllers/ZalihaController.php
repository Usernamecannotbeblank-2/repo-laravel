<?php

namespace App\Http\Controllers;

use App\Http\Requests\ZalihaStoreRequest;
use App\Http\Requests\ZalihaUpdateRequest;
use App\Models\Zaliha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ZalihaController extends Controller
{
    public function index(Request $request): View
    {
        $zalihas = Zaliha::all();

        return view('zaliha.index', [
            'zalihas' => $zalihas,
        ]);
    }

    public function create(Request $request): View
    {
        return view('zaliha.create');
    }

    public function store(ZalihaStoreRequest $request): RedirectResponse
    {
        $zaliha = Zaliha::create($request->validated());

        $request->session()->flash('zaliha.id', $zaliha->id);

        return redirect()->route('zalihas.index');
    }

    public function show(Request $request, Zaliha $zaliha): View
    {
        return view('zaliha.show', [
            'zaliha' => $zaliha,
        ]);
    }

    public function edit(Request $request, Zaliha $zaliha): View
    {
        return view('zaliha.edit', [
            'zaliha' => $zaliha,
        ]);
    }

    public function update(ZalihaUpdateRequest $request, Zaliha $zaliha): RedirectResponse
    {
        $zaliha->update($request->validated());

        $request->session()->flash('zaliha.id', $zaliha->id);

        return redirect()->route('zalihas.index');
    }

    public function destroy(Request $request, Zaliha $zaliha): RedirectResponse
    {
        $zaliha->delete();

        return redirect()->route('zalihas.index');
    }

    // ADMIN ZALIHAS VIEW

    public function admin_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $zalihas = Zaliha::with('parket')->get();

        return view('admin.zalihas_index', ['zalihas' => $zalihas]);
    }
}
