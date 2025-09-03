<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $rumahSakitList = RumahSakit::all();
        
        $query = Pasien::with('rumahSakit');
        
        if ($request->rumah_sakit_id) {
            $query->where('rumah_sakit_id', $request->rumah_sakit_id);
        }
        
        $pasien = $query->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('pasien.table', compact('pasien'))->render()
            ]);
        }

        return view('pasien.index', compact('pasien', 'rumahSakitList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $rumahSakitList = RumahSakit::all();
        return view('pasien.create', compact('rumahSakitList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id'
        ]);

        Pasien::create($request->all());

        return redirect()->route('pasien.index')
                        ->with('success', 'Pasien berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasien $pasien)
    {
        //
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasien $pasien)
    {
        //
        $rumahSakitList = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahSakitList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        //
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id'
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasien.index')
                        ->with('success', 'Pasien berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasien $pasien)
    {
        //
        try {
            $pasien->delete();
            return response()->json(['success' => true, 'message' => 'Pasien berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
