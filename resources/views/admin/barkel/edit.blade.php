@extends('admin.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Data</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.barmas.index')}}" style="color: rgb(112, 112, 112)">Barang Keluar</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Edit</li>
@endsection
@section('content')
     <div class="row">
        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing mt-3">
            <div class="widget-content widget-content-area br-8 p-3">
                <div class="alert alert-info mb-3">
                    <strong>Informasi Stok Awal:</strong> 
                    Stok awal barang ini adalah <strong>{{ $jumlah_keluar_lama }}</strong>.
                </div>
                <form class="row g-3 needs-validation" method="POST" action="{{route('admin.barkel.update', $data->id)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="col-md-6 position-relative">
                        <div class="form-group">
                            <label for="id_brg" class="form-label">Nama Barang</label>
                            <select name="id_brg" id="id_brg" class="form-control" required>
                                <option value="" hidden>Pilih Barang</option>
                                @foreach ($barang as $brg)
                                    <option value="{{ $brg->id }}" data-stok="{{ $brg->stok }}"
                                        {{ $brg->id == $data->id_brg ? 'selected' : '' }}>
                                        {{ $brg->id_brg }} {{ $brg->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                
                    <div class="col-md-6 position-relative">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control w-100" name="tanggal" id="tanggal"
                            value="{{ $data->tanggal }}" />
                    </div>
                
                    <div class="col-md-6 position-relative">
                        <label for="jumlah_keluar" class="form-label">Jumlah Keluar</label>
                        <input type="number" class="form-control w-100" name="jumlah_keluar" id="jumlah_keluar"
                            value="{{ $data->keluar }}" />
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
@endsection
