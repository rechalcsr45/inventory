@extends('admin.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Barang</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.databrg.index')}}" style="color: rgb(112, 112, 112)">Data Barang</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Edit</li>
@endsection
@section('content')
     <div class="row">
        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing mt-3">
            <div class="widget-content widget-content-area br-8 p-3">
                <form class="row g-3 needs-validation" method="POST" action="{{route('admin.databrg.update', $data->id)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="col-md-6 position-relative">
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Barang</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{$data->name}}" />
                        </div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <label for="name_sup" class="form-label">Suplier</label>
                        <select name="name_sup" id="name_sup" class="form-control">
                            <option value="" hidden>Pilih Suplier</option>
                            @foreach($suplier as $sup)
                                <option value="{{ $sup->id }}" {{ $data->name_sup == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name_sup }}
                                </option>
                            @endforeach
                        </select>
                    </div> 
                    <div class="col-md-6 position-relative">
                        <label for="stok_min" class="form-label">Stok Minimum</label>
                        <input type="text" class="form-control w-100" name="stok_min" id="stok_min"
                            value="{{$data->stok_min}}" />
                    </div>
                    <div class="col-md-6 position-relative">
                        <label for="jenis" class="form-label">Kategori</label>
                        <select name="jenis" id="jenis" class="form-control">
                            <option value="" hidden>Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ $data->jenis == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div> 
                    <div class="col-md-6 position-relative">
                        <label for="satuan" class="form-label">Satuan</label>
                        <select name="satuan" id="satuan" class="form-control">
                            <option value="" hidden>Pilih Satuan</option>
                            @foreach($satuans as $satuan)
                                <option value="{{ $satuan->id }}" {{ $data->satuan == $satuan->id ? 'selected' : '' }}>
                                    {{ $satuan->satuan }}
                                </option>
                            @endforeach
                        </select>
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
