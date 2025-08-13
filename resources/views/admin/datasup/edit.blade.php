@extends('admin.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Suplier</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.datasup.index')}}" style="color: rgb(112, 112, 112)">Data Suplier</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Edit</li>
@endsection
@section('content')
     <div class="row">
        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing mt-3">
            <div class="widget-content widget-content-area br-8 p-3">
                <form class="row g-3 needs-validation" method="POST" action="{{route('admin.datasup.update', $data->id)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="col-md-6 position-relative">
                        <div class="form-group">
                            <label for="name_sup" class="form-label">Nama Suplier</label>
                            <input type="text" name="name_sup" id="name_sup" class="form-control"
                                value="{{$data->name_sup}}" />
                        </div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" name="email" id="email" class="form-control"
                                value="{{$data->email}}" />
                        </div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control w-100" name="alamat" id="alamat"
                            value="{{$data->alamat}}" />
                    </div>
                    <div class="col-md-6 position-relative">
                        <label for="telp" class="form-label">Telepon</label>
                        <input type="text" class="form-control w-100" name="telp" id="telp"
                            value="{{$data->telp}}" />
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