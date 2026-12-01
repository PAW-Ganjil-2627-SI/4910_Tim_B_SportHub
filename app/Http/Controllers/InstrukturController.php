<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class InstrukturController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:admin', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    private function rules(): array
    {
        return [
            'nama'    => 'required|string|max:255',
            'lisensi' => 'required|string|max:255',
            'cabang'  => 'required|in:Futsal,Badminton,Basket,Voli,Tenis,Renang',
            'telepon' => 'required|string|max:20',
        ];
    }

    public function index()
    {
        $instrukturs = Instruktur::latest()->get();

        return view('instruktur.index', compact('instrukturs'));
    }

    public function create()
    {
        return view('instruktur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Instruktur::create($data);

        return redirect()->route('instruktur.index')
            ->with('success', 'Instruktur berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Instruktur $instruktur)
    {
        return view('instruktur.show', compact('instruktur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instruktur $instruktur)
    {
        return view('instruktur.edit', compact('instruktur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Instruktur $instruktur)
    {
        $data = $request->validate($this->rules());

        $instruktur->update($data);

        return redirect()->route('instruktur.index')
            ->with('success', 'Instruktur berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Instruktur $instruktur)
    {
        $instruktur->delete();

        return redirect()->route('instruktur.index')
            ->with('success', 'Instruktur berhasil dihapus!');
    }
}
