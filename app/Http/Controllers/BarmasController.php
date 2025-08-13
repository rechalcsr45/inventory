<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barmas;
use App\Models\Data;

class BarmasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $barangMasuk = Barmas::with('barang')->get();
        return view('admin.barmas.index',compact('barangMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $barang = Data::all();
        $lastTransaksi = Barmas::latest('id')->first();
        $idTransaksi = $this->generateIdTransaksi($lastTransaksi);
        return view('admin.barmas.create', compact('barang','idTransaksi'));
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
            'id_brg' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah_masuk' => 'required',
        ]);

        $barang = Data::findOrFail($request->id_brg);
        $barang->stok += $request->jumlah_masuk;
        $barang->save();
        $lastTransaksi = Barmas::latest('id')->first();
        $newIdTransaksi = $this->generateIdTransaksi($lastTransaksi);
        $totalStok = $barang->stok + $request->jumlah_masuk;

        Barmas::create([
            'id_transaksi' => $newIdTransaksi,
            'id_brg' => $barang->id_brg,
            'tanggal' => $request->tanggal,
            'jumlah_masuk' => $request->jumlah_masuk,
            'total_stok' => $barang->stok,
        ]);

        

        return redirect()->route('admin.barmas.index')->with('success', 'Data Barang Masuk berhasil ditambahkan!');
    }

    private function generateIdTransaksi($lastTransaksi)
    {
        $prefix = 'TRX-';
        $lastId = $lastTransaksi ? $lastTransaksi->id_transaksi : null;

        if ($lastId === null) {
            return $prefix . str_pad(1, 3, '0', STR_PAD_LEFT);
        }

        $lastNumber = (int) substr($lastId, 4);
        $newNumber = $lastNumber + 1;

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Barmas::findOrFail($id);
        $barang = Data::all();
        return view('admin.barmas.edit',compact('data','barang'));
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
            'id_brg' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah_masuk' => 'required',
        ]);

        $data = Barmas::findOrFail($id);
        $barang = Data::where('id_brg', $data->id_brg)->first();
    
    if (!$barang) {
        return back()->with('error', 'Barang terkait tidak ditemukan!');
    }
        $barang->stok = $request->jumlah_masuk;
        $barang->save();
        $data->update([
            'id_brg' => $barang->id_brg, // Pastikan menyimpan id_brg bukan id
            'tanggal' => $request->tanggal,
            'jumlah_masuk' => $request->jumlah_masuk,
            'total_stok' => $barang->stok,
        ]);
        // Tambahkan return redirect setelah update
        return redirect()->route('admin.barmas.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $barmas = Barmas::findOrFail($id);
        $barmas->delete();
        return redirect()->route('admin.barmas.index')->with(['success'=>'Data Berhasil Dihapus']);
    }
}
