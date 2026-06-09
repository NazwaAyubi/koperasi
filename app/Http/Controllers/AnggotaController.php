<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $anggotas = Anggota::all();

         return view('anggota.index', compact('anggotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'nama'=>'required',
        'alamat'=>'required',
        'telepon'=>'required'
    ]);

    Anggota::create([
        'nama'=>$request->nama,
        'alamat'=>$request->alamat,
        'telepon'=>$request->telepon
    ]);

    return redirect('/anggota');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'telepon' => 'required'
    ]);

    $anggota = Anggota::findOrFail($id);

    $anggota->update([
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'telepon' => $request->telepon
    ]);

    return redirect('/anggota');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect('/anggota');
    }
}
