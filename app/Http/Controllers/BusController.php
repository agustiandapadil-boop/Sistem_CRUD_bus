<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(): View
    {
        $bus = Bus::latest()->paginate(5);
        return view('bus.index', compact('bus'));
    }

    public function create(): View
    {
        return view('bus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_bus'  => 'required|min:2',
            'pabrikan'   => 'required|min:3',
            'rute'       => 'required|min:5',
            'nomor_plat' => 'required|min:5',
            'nama_pengemudi' => 'required|min:3',
        ]);

        Bus::create([
            'nomor_bus'  => $request->nomor_bus,
            'pabrikan'   => $request->pabrikan,
            'rute'       => $request->rute,
            'nomor_plat' => $request->nomor_plat,
            'nama_pengemudi' => $request->nama_pengemudi,
        ]);

        return redirect()->route('bus.index')->with('success', 'Data ditambahkan');
    }

    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        return view('bus.edit', compact('bus'));
    }

    public function update(Request $request, $id)
    {
        $bus = Bus::findOrFail($id);

        $request->validate([
            'nomor_bus'  => 'required|min:2',
            'pabrikan'   => 'required|min:3',
            'rute'       => 'required|min:5',
            'nomor_plat' => 'required|min:5',
            'nama_pengemudi' => 'required|min:3',
        ]);

        $bus->update([
            'nomor_bus'  => $request->nomor_bus,
            'pabrikan'   => $request->pabrikan,
            'rute'       => $request->rute,
            'nomor_plat' => $request->nomor_plat,
            'nama_pengemudi' => $request->nama_pengemudi,
        ]);

        return redirect()->route('bus.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();

        return redirect()->route('bus.index')->with('success', 'Data berhasil dihapus');
    }
}