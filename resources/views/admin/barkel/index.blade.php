@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Transaksi</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Barang Keluar</li>
@endsection

@section('content')
    <p class="mt-2 text-white">
        <a href="{{ route('admin.barkel.create') }}" class="btn btn-success">Tambah Barang</a>
    </p>

    <div class="widget-content widget-content-area br-8">
        <table id="zero-config" class="table dt-table-hover" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">ID Transaksi</th>
                    <th class="text-center">Barang</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Jumlah Keluar</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangKel as $data)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $data->id_transaksi }}</td>
                        <td class="text-center">
                            {{ $data->id_brg }} - {{ $data->barang->name }}
                        </td>
                        <td class="text-center">{{ $data->tanggal }}</td>
                        <td class="text-center">{{ $data->jumlah_keluar }}</td>                       
                        <td class="text-center">
                            <button type="button" class="btn btn-success" 
                                onclick="modalBtn({{ json_encode([
                                    'name' => $data->barang->name,
                                    'id_transaksi' => $data->id_transaksi,
                                    'tanggal' => $data->tanggal,
                                    'jumlah_keluar' => $data->jumlah_keluar,
                                ]) }})" 
                                data-bs-toggle="modal" data-bs-target="#lihatData">
                                <i class="fa fa-eye"></i>
                            </button>
                            {{-- <a href="{{ route('admin.barkel.edit', $data->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a> --}}
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                action="{{ route('admin.barkel.destroy', $data->id) }}" method="POST" class="d-inline">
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
                        <h5 class="modal-title text-white" id="exampleModalLabel">Detail Barang</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Nama Barang:</h3>
                                <p class="text-white" id="name"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">ID Transaksi:</h3>
                                <p class="text-white" id="id_transaksi"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Tanggal:</h3>
                                <p class="text-white" id="tanggal"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Jumlah Keluar:</h3>
                                <p class="text-white" id="jumlah_keluar"></p>
                            </div>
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
            document.getElementById('name').innerText = data.name;
            document.getElementById('id_transaksi').innerText = data.id_transaksi;
            document.getElementById('tanggal').innerText = data.tanggal;
            document.getElementById('jumlah_keluar').innerText = data.jumlah_keluar;
        }
    </script>
@endsection