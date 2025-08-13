@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Data</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.satuan.index')}}" style="color: rgb(112, 112, 112)">Satuan Barang</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing mt-3">
            <div class="widget-content widget-content-area br-8 p-3">
                <form class="row g-3 needs-validation" method="POST" action="{{ route('admin.satuan.update', $satuan->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="col-md-6 position-relative">
                        <label for="satuan" class="form-label">Nama Satuan</label>
                        <input type="text" name="satuan" id="satuan" class="form-control"  value="{{$satuan->satuan}}" />
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
