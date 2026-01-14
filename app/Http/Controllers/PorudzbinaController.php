<?php

namespace App\Http\Controllers;



use App\Http\Requests\PorudzbinaStoreRequest;
use App\Http\Requests\PorudzbinaUpdateRequest;
use App\Http\Requests\VozacPreuzmiRequest;
use App\Models\Parket;
use App\Models\Porudzbina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PorudzbinaController extends Controller
{
    public function kupac(Request $request): View
    {
        if (auth()->user()->role !== 'kupac' && auth()->user()->role !== 'admin') {
            abort(401);
        }
        $porudzbinas = auth()->user()->porudzbinas;
        return view('porudzbina.kupac', [
            'porudzbinas' => $porudzbinas,
        ]);
    }

    public function vozac(Request $request): View
    {
        if (auth()->user()->role !== 'vozac' && auth()->user()->role !== 'admin') {
            abort(401);
        }
        $isporuke = auth()->user()->isporuke;
        return view('porudzbina.vozac', [
            'porudzbinas' => $isporuke,
        ]);
    }

    public function index(Request $request): View
    {

        $porudzbinas = Porudzbina::all();

        return view('porudzbina.index', [
            'porudzbinas' => $porudzbinas,
        ]);
    }

    public function vozac_index(Request $request): View
    {
        if (auth()->user()->role !== 'vozac' && auth()->user()->role !== 'admin') {
            abort(401);
        }
        

        $porudzbinas = Porudzbina::whereNull('vozac_id')->get();

        return view('porudzbina.vozac_index', [
            'porudzbinas' => $porudzbinas,
        ]);
    }

    public function vozac_update(VozacPreuzmiRequest $request, Porudzbina $porudzbina): RedirectResponse
    {
        

        $data = $request->validated();

        
        $data['vozac_id'] = auth()->user()->id;

        $porudzbina->update([
            'vozac_id' => $data['vozac_id'],
            'status' => $data['status']
        ]);
        
        $request->session()->flash('porudzbina.id', $porudzbina->id);

        return redirect()->route('porudzbine_vozaca');
    }

    public function createe(Request $request, $id): View
    {
        $parket = Parket::findOrFail($id);
        return view('porudzbina.create', ['parket' => $parket]);
    }

    public function store(PorudzbinaStoreRequest $request): RedirectResponse
    {
        
        $data = $request->validated();

        $data['kupac_id'] = auth()->user()->id;
        $data['vozac_id'] = null;
        $data['zaliha_id'] = $request->parket_id;

        $porudzbina = Porudzbina::create($data);

        $request->session()->flash('porudzbina.id', $porudzbina->id);

        return redirect()->route('porudzbine_kupca');
    }

    public function show(Request $request, Porudzbina $porudzbina): View
    {
        return view('porudzbina.show', [
            'porudzbina' => $porudzbina,
        ]);
    }

    public function edit(Request $request, Porudzbina $porudzbina): View
    {
        return view('porudzbina.edit', [
            'porudzbina' => $porudzbina,
        ]);
    }

    public function update(PorudzbinaUpdateRequest $request, Porudzbina $porudzbina): RedirectResponse
    {
        $porudzbina->update($request->validated());

        $request->session()->flash('porudzbina.id', $porudzbina->id);

        return redirect()->route('porudzbinas.index');
    }

    public function destroy(Request $request, Porudzbina $porudzbina): RedirectResponse
    {
        $porudzbina->delete();

        return redirect()->route('porudzbinas.index');
    }

    // ADMIN PORUDZBINAS VIEW

    public function admin_index(Request $request): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(401);
        }
        $porudzbinas = Porudzbina::with('zaliha', 'kupac', 'vozac')->get();
        return view('admin.porudzbinas_index', ['porudzbinas' => $porudzbinas]);
    }
}
