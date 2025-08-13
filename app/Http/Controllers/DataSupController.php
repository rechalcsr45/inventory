<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Suplier;
use Barryvdh\DomPDF\Facade\pdf;

class DataSupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Suplier::query();

        if ($request->ajax()) {
            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where('nama', 'like', "%{$search}%");
            }
            $suplier = $query->get();
    
            // Kembalikan data dalam format JSON untuk AJAX
            return response()->json(['suplier' => $suplier]);
        }
        $user = Auth::user();
        $suplier = $query->get();   
        return view('admin.datasup.index', compact('user', 'suplier'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.datasup.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_sup' => 'required|string',
            'email' => 'required',
            'alamat' => 'required|string',
            'telp' => 'required|string',
        ]);

        $suplier = Suplier::create([
            'name_sup' => $request->name_sup,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'telp' => $request->telp,
        ]);

        return redirect()->route('admin.datasup.index')->with('Success', 'Barang berhasil ditambahkan !');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function cetakPdf(string $id)
    {
        $data = Suplier::findOrFail($id);
        $pdf = Pdf::loadView('admin.datasup.pdf', compact('data'));

        return $pdf->stream('Data-Suplier-' . $data->name_sup . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Suplier::findOrFail($id);
        return view('admin.datasup.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name_sup' => 'required|string',
            'email' => 'required',
            'alamat' => 'required|string',
            'telp' => 'required|string',
        ]);

        $data = Suplier::findOrFail($id);
        $data->update($validatedData);
        return redirect()->route('admin.datasup.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $suplier = Suplier::findOrFail($id);
        $suplier->delete();
        return redirect()->route('admin.datasup.index')->with(['success'=>'Data Berhasil Dihapus']);
    }
}
