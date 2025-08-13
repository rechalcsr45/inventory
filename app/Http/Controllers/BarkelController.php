<?php

namespace App\Http\Controllers;

use App\Models\Barkel;
use App\Models\Data;
use Illuminate\Http\Request;

class BarkelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $barangKel = Barkel::with('barang')->get();
        return view('admin.barkel.index',compact('barangKel'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $barang = Data::all();
        $lastTransaksi = Barkel::latest('id')->first();
        $idTransaksi = $this->generateIdTransaksi($lastTransaksi);
        return view('admin.barkel.create', compact('barang','idTransaksi'));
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
            'jumlah_keluar' => 'required',
        ]);
        $barang = Data::findOrFail($request->id_brg);
        if ($request->jumlah_keluar > $barang->stok) {
            return back()->withErrors(['jumlah_keluar' => 'Jumlah melebihi stok yang tersedia.'])->withInput();
        }
        $barang -> stok -= $request->jumlah_keluar;
        $barang -> save();
        $lastTransaksi = Barkel::latest('id')->first();
        $newIdTransaksi = $this->generateIdTransaksi($lastTransaksi);
        $sisaStok = $barang->stok - $request->jumlah_keluar;

        Barkel::create([
            'id_transaksi' => $newIdTransaksi,
            'id_brg' => $barang->id_brg,
            'tanggal' => $request->tanggal,
            'jumlah_keluar' => $request->jumlah_keluar,
            'sisa_stok' => $barang->stok,
        ]);

        return redirect()->route('admin.barkel.index')->with('Success', 'Data berhasil keluar');
    }

    private function generateIdTransaksi($lastTransaksi)
    {
        $prefix = 'TRK-';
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
        $data = Barkel::findOrFail($id);
        $barang = Data::all();
        $jumlah_keluar_lama = Data::where('id_brg', $data->id_brg)->first()->stok + $data->jumlah_keluar;
        return view('admin.barkel.edit', compact('data','barang','jumlah_keluar_lama'));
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
            'jumlah_keluar' => 'required',
        ]);

        $data = Barkel::findOrFail($id);
        $barang = Data::where('id_brg', $data->id_brg)->first();
    
        if (!$barang) {
            return back()->with('error', 'Barang terkait tidak ditemukan!');
        }
        $jumlah_keluar_lama = $data->jumlah_keluar;

        // Kembalikan stok ke kondisi sebelum transaksi lama
        $barang->stok += $jumlah_keluar_lama;
        
        // Pastikan stok cukup
        if ($request->jumlah_keluar > $barang->stok) {
            return back()->withErrors(['jumlah_keluar' => 'Jumlah melebihi stok yang tersedia setelah pembaruan.'])->withInput();
        }
        
        // Kurangi dengan jumlah keluar yang baru
        $barang->stok -= $request->jumlah_keluar;
        $barang->save();
        
        $data->update([
            'id_brg' => $barang->id_brg, 
            'tanggal' => $request->tanggal,
            'jumlah_keluar' => $request->jumlah_keluar,
            'total_stok' => $barang->stok,
        ]);
        // Tambahkan return redirect setelah update
        return redirect()->route('admin.barkel.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $barkel = Barkel::findOrFail($id);
        $barkel->delete();
        return redirect()->route('admin.barkel.index')->with(['success'=>'Data Berhasil Dihapus']);
    }
}
