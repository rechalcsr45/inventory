<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Data;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Suplier;

class DataBrgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Data::query();

        if ($request->ajax()) {
            if ($request->has('search')) {
                $search = $request->input('search');
                $query->whereRaw('LOWER(jenis) LIKE ?', ["%{$search}%"]);
            }
            $barang = $query->get();
    
            // Kembalikan data dalam format JSON untuk AJAX
            return response()->json(['barang' => $barang]);
        }
        
        $user = Auth::user();
        $barang = $query->get();
        $suplier = Suplier::all();
        $kategori = Kategori::all();
        return view('admin.databrg.index', compact('user','barang', 'suplier', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $satuans = Satuan::all();
        $suplier = Suplier::all();
        $kategori = Kategori::all();
        return view('admin.databrg.create',compact('satuans', 'suplier', 'kategori'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $lastBarang = Data::latest('id_brg')->first();
        $newIdBarang = $this->generateIdBarang($lastBarang);
        $request->validate([
            'name' => 'required|string',
            'name_sup' => 'required|exists:suplier,name_sup',
            'jenis' => 'required|exists:kategori,jenis',
            'stok_min' => 'required|string',
            'satuan' => 'required|exists:satuans,satuan',
        ]);
        $suplierId = Suplier::where('name_sup', $request->name_sup)->first()->id;
        $satuanId = Satuan::where('satuan', $request->satuan)->first()->id;
        $jenisId = Kategori::where('jenis', $request->jenis)->first()->id;

        $barang = Data::create([
            'id_brg' => $newIdBarang,
            'name' => $request->name,
            'name_sup' => $suplierId,
            'jenis' => $jenisId,
            'stok' => 0,
            'stok_min' => $request->stok_min,
            'satuan' => $satuanId,
        ]);

        return redirect()->route('admin.databrg.index')->with('Success', 'Barang berhasil ditambahkan !');
    }
    private function generateIdBarang($lastBarang)
    {
        $prefix = 'BRG-';
        $lastId = $lastBarang ? $lastBarang->id_brg : null;

        if ($lastId === null) {
            return $prefix . str_pad(1, 3, '0', STR_PAD_LEFT); // Jika belum ada barang, mulai dari 1
        }

        $lastNumber = (int) substr($lastId, 4); // Ambil angka setelah 'BRG-'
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
        $data = Data::findOrFail($id);
        $suplier = Suplier::all();
        $satuans = Satuan::all();
        $kategori = Kategori::all();
        return view('admin.databrg.edit', compact('data','satuans', 'suplier', 'kategori'));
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
        'name' => 'required|string',
        'name_sup' => 'required|exists:suplier,id',
        'jenis' => 'required|exists:kategori,id',
        'stok_min' => 'required|string',
        'satuan' => 'required|exists:satuans,id'
    ]);

    $data = Data::findOrFail($id);

    $data->name = $request->name;
    $data->name_sup = $request->name_sup;
    $data->jenis = $request->jenis;
    $data->stok_min = $request->stok_min;
    $data->satuan = $request->satuan;

    $data->save();
    // Tambahkan return redirect setelah update
    return redirect()->route('admin.databrg.index')->with('success', 'Data berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $barang = Data::findOrFail($id);
        $barang->delete();
        return redirect()->route('admin.databrg.index')->with(['success'=>'Data Berhasil Dihapus']);
    }
}
