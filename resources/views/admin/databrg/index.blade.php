@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Barang</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Data Barang</li>
@endsection

@section('content')
    <p class="mt-2 text-white">
        <a href="{{ route('admin.databrg.create') }}" class="btn btn-success">Tambah Barang</a>
    </p>

    <div class="widget-content widget-content-area br-8">
        <table id="zero-config" class="table dt-table-hover" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">ID Barang</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Nama Suplier</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barang as $data)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $data->id_brg }}</td>
                        <td class="text-center">{{ $data->name }}</td>
                        <td class="text-center">
                            {{ $data->suplier?->name_sup ?? 'Suplier tidak ditemukan' }}
                        </td>
                        <td class="text-center">
                            {{ $data->kategori?->jenis ?? 'Jenis tidak ditemukan' }}
                        </td>
                        <td class="text-center">{{ $data->stok }}</td>
                        <td class="text-center">{{ $data->satuans->satuan }}</td>                        
                        <td class="text-center">
                            <button type="button" class="btn btn-success" onclick="modalBtn({{ json_encode($data) }})" 
                                data-bs-toggle="modal" data-bs-target="#lihatData">
                                <i class="fa fa-eye"></i>
                            </button>
                            <a href="{{ route('admin.databrg.edit', $data->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                action="{{ route('admin.databrg.destroy', $data->id) }}" method="POST" class="d-inline">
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
                                <h3 class="text-white fs-5 mt-3">Nama Barang :</h3>
                                <p class="text-white" id="name"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">ID Barang :</h3>
                                <p class="text-white" id="id_brg"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Suplier :</h3>
                                <p class="text-white" id="name_sup"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Stok:</h3>
                                <p class="text-white" id="stok"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Satuan:</h3>
                                <p class="text-white" id="satuan"></p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-white fs-5 mt-3">Kategori:</h3>
                                <p class="text-white" id="jenis"></p>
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
            document.getElementById('id_brg').innerText = data.id_brg;
            document.getElementById('name_sup').innerText = data.suplier.name_sup;
            document.getElementById('stok').innerText = data.stok;
            document.getElementById('satuan').innerText = data.satuans.satuan;
            document.getElementById('jenis').innerText = data.kategori.jenis;
        }
    </script>
    <script>
   $(document).ready(function() {
    $('#zero-config').DataTable({
        "searching": true,
        "columnDefs": [
            { "searchable": true, "targets": [3] } // Kolom ke-3 adalah kolom Jenis
        ],
        "search": {
            "caseInsensitive": true // Nonaktifkan pencarian case-sensitive
        }
    });
});

</script>
@endsection