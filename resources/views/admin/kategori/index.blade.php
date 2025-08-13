@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Data</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Kategori Barang</li>
@endsection

@section('content')
    <p class="mt-2 text-white">
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-success">Tambah Kategori</a>
    </p>

    <div class="widget-content widget-content-area br-8">
        <table id="zero-config" class="table dt-table-hover" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $data)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $data->jenis }}</td>                        
                        <td class="text-center">
                            <a href="{{ route('admin.kategori.edit', $data->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                action="{{ route('admin.kategori.destroy', $data->id) }}" method="POST" class="d-inline">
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
    </div>
@endsection