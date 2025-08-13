@extends('owner.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Page</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Dashboard</li>
@endsection
@section('content')
    @if ($barangStokMin->count())
    <div class="widget-content widget-content-area br-8" style="margin-top: 24px">
        <h5 style="padding-top: 12px; padding-left: 15px;">
            <i class='fas fa-exclamation-circle me-2' style='font-size:19px;'></i>
            Stok barang yang sudah mencapai batas minimum
        </h5>

        <table id="zero-config" class="table dt-table-hover">
            <thead>
                <tr>
                    <th class="text-center">ID Barang</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Stok Minimum</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangStokMin as $barang)
                <tr>
                    <td class="text-center">{{ $barang->id_brg }}</td>
                    <td class="text-center">{{ $barang->name }}</td>
                    <td class="text-center">{{ $barang->jenis }}</td>
                    <td class="text-center">{{ $barang->stok }}</td>
                    <td class="text-center">{{ $barang->stok_min }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="mt-4">Semua stok aman.</p>
@endif
@endsection
