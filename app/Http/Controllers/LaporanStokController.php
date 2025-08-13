<?php

namespace App\Http\Controllers;

use App\Models\Barkel;
use App\Models\Barmas;
use Illuminate\Http\Request;
use App\Models\Data;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanStokController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    $filter = $request->get('filter');
    if ($request->ajax()) {
        if ($filter === 'min') {
            $data = Data::with('satuans','kategori')->whereColumn('stok', '<=', 'stok_min')->get();
        } else {
            $data = Data::with('satuans','kategori')->get();
        }
        return response()->json($data);
    }
    // Pastikan mengembalikan view yang benar untuk laporan stok
    $data = Data::with('satuans')->get();
    if (request()->is('owner/*')) {
        return view('owner.laporan.index', compact('data'));
    } else {
        return view('admin.laporan.index', compact('data'));
    }
}

public function laporan_barmas(Request $request)
{
    if ($request->ajax()) {
        $tgl_awal = $request->input('tgl_awal');
        $tgl_akhir = $request->input('tgl_akhir');
        
        $query = Barmas::with('barang')->orderBy('tanggal', 'asc');
        
        if ($tgl_awal && $tgl_akhir) {
            $query->whereDate('tanggal', '>=', $tgl_awal)
                  ->whereDate('tanggal', '<=', $tgl_akhir);
        }
        
        return response()->json($query->get());
    }
    
    // Pastikan view ini benar-benar ada
    if (request()->segment(1) === 'owner') {
        return view('owner.laporan.laporan_barmas');
    } else {
        return view('admin.laporan.laporan_barmas');
    }
}

public function laporan_barkel(Request $request)
{
    if ($request->ajax()) {
        $tgl_awal = $request->input('tgl_awal');
        $tgl_akhir = $request->input('tgl_akhir');
        
        $query = Barkel::with('barang')->orderBy('tanggal', 'asc');
        
        if ($tgl_awal && $tgl_akhir) {
            $query->whereDate('tanggal', '>=', $tgl_awal)
                  ->whereDate('tanggal', '<=', $tgl_akhir);
        }
        
        return response()->json($query->get());
    }
    
    // Pastikan view ini benar-benar ada
    if (request()->segment(1) === 'owner') {
        return view('owner.laporan.laporan_barkel');
    } else {
        return view('admin.laporan.laporan_barkel');
    }
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function cetak(Request $request)
    {
        $filter = $request->input('filter');

        if($filter === 'min') {
            $data = Data::whereColumn('stok', '<=', 'stok_min')->get();
        }else{
            $data = Data::all();
        }

        $pdf = Pdf::loadView('admin.laporan.pdf',compact('data','filter'));
        return $pdf->stream('laporan-stok.pdf');
    }

    public function barmas_pdf(Request $request)
    {
        $tgl_awal = $request->input('tgl_awal');
        $tgl_akhir = $request->input('tgl_akhir');
    
        $query = Barmas::with('barang')->orderBy('tanggal', 'asc');
    
        if ($tgl_awal && $tgl_akhir) {
            $query->whereDate('tanggal', '>=', $tgl_awal)
                  ->whereDate('tanggal', '<=', $tgl_akhir);
        }
    
        $data = $query->get();
    
        if (!view()->exists('admin.laporan.barmas_pdf')) {
            return "View tidak ditemukan!";
        }
    
        $pdf = Pdf::loadView('admin.laporan.barmas_pdf', compact('data', 'tgl_awal', 'tgl_akhir'))
                  ->setPaper('A4', 'portrait');
    
        return $pdf->stream('laporan-barmas.pdf');
    }
    
    public function barkel_pdf(Request $request)
    {
        $tgl_awal = $request->input('tgl_awal');
        $tgl_akhir = $request->input('tgl_akhir');
    
        $query = Barkel::with('barang')->orderBy('tanggal', 'asc');
    
        if ($tgl_awal && $tgl_akhir) {
            $query->whereDate('tanggal', '>=', $tgl_awal)
                  ->whereDate('tanggal', '<=', $tgl_akhir);
        }
    
        $data = $query->get();
    
        if (!view()->exists('admin.laporan.barkel_pdf')) {
            return "View tidak ditemukan!";
        }
    
        $pdf = Pdf::loadView('admin.laporan.barkel_pdf', compact('data', 'tgl_awal', 'tgl_akhir'))
                  ->setPaper('A4', 'portrait');
    
        return $pdf->stream('laporan-barkel.pdf');
    }

    // public function filterStok(Request $request)
    // {
    //     $filter = $request->filter;

    //     if ($filter === 'min') {
    //         $data = Data::with('satuans')->whereColumn('stok', '<=', 'min_stok')->get();
    //     } else {
    //         $data = Data::with('satuans')->get();
    //     }

    //     return response()->json($data);
    // }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
