<?php

namespace App\Http\Controllers;

use App\Http\Requests\AzuriranjeStoreRequest;
use App\Http\Requests\AzuriranjeUpdateRequest;
use App\Models\Azuriranje;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AzuriranjeController extends Controller
{
    public function index(Request $request): View
    {
        $azuriranjes = Azuriranje::all();

        return view('azuriranje.index', [
            'azuriranjes' => $azuriranjes,
        ]);
    }

    public function create(Request $request): View
    {
        return view('azuriranje.create');
    }

    public function store(AzuriranjeStoreRequest $request): RedirectResponse
    {
        $azuriranje = Azuriranje::create($request->validated());

        $request->session()->flash('azuriranje.id', $azuriranje->id);

        return redirect()->route('azuriranjes.index');
    }

    public function show(Request $request, Azuriranje $azuriranje): View
    {
        return view('azuriranje.show', [
            'azuriranje' => $azuriranje,
        ]);
    }

    public function edit(Request $request, Azuriranje $azuriranje): View
    {
        return view('azuriranje.edit', [
            'azuriranje' => $azuriranje,
        ]);
    }

    public function update(AzuriranjeUpdateRequest $request, Azuriranje $azuriranje): RedirectResponse
    {
        $azuriranje->update($request->validated());

        $request->session()->flash('azuriranje.id', $azuriranje->id);

        return redirect()->route('azuriranjes.index');
    }

    public function destroy(Request $request, Azuriranje $azuriranje): RedirectResponse
    {
        $azuriranje->delete();

        return redirect()->route('azuriranjes.index');
    }
}
