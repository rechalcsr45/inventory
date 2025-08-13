@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Suplier</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Data Suplier</li>
@endsection

@section('content')
    <p class="mt-2 text-white">
        <a href="{{ route('admin.datasup.create') }}" class="btn btn-success">Tambah Suplier</a>
    </p>


    <div class="widget-content widget-content-area br-8">
        <table id="zero-config" class="table dt-table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suplier as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->name_sup }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td>{{ $data->telp }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-success" onclick="modalBtn({{ json_encode($data) }})" 
                                data-bs-toggle="modal" data-bs-target="#lihatData">
                                <i class="fa fa-eye"></i>
                            </button>
                            <a href="{{ route('admin.datasup.edit', $data->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                action="{{ route('admin.datasup.destroy', $data->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Detail Data -->
        <div class="modal fade" id="lihatData" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-white" id="exampleModalLabel">Detail Suplier</h5>
                        <a href="{{ route('admin.datasup.pdf', $data->id) }}" class="btn btn-info"><i class="fas fa-download"></i></a>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Nama Suplier:</h3>
                                <p class="text-white" id="name_sup"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Email:</h3>
                                <p class="text-white" id="email"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Alamat:</h3>
                                <p class="text-white" id="alamat"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Telepon:</h3>
                                <p class="text-white" id="telp"></p>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function modalBtn(data) {
            console.log(data);
            document.getElementById('name_sup').innerText = data.name_sup;
            document.getElementById('email').innerText = data.email;
            document.getElementById('alamat').innerText = data.alamat;
            document.getElementById('telp').innerText = data.telp;
        }
    </script>
@endsection