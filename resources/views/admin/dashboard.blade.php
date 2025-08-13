@extends('admin.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Page</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Dashboard</li>
@endsection
@section('content')
<!-- Container untuk cards -->
<div style="display: flex; flex-wrap: wrap; gap: 13px;">
    {{-- kalo mau responsif tambah flex-wrap: wrap; --}}
    <!-- Card 1 -->
    
    <div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
        <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
            <a href="{{ route('admin.databrg.index') }}" style="text-decoration: none; color: inherit; padding: 16px; display: block;">
                <p style="margin-bottom: 0; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #6b7280;">Data Barang</p>
                <h5 style="margin-bottom: 8px; font-weight: 700; font-size: 20px; color: #111827;">{{$totalBarang}}</h5>
                <p style="margin-bottom: 0; color: #6b7280;">
                    <span style="color: #10b981; font-weight: 700;">+{{$todayBarang}}</span> since last week
                </p>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(to top left, #3b82f6, #8b5cf6); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-box" style="font-size: 24px;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
    

    <!-- Card 2 -->
    <div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
        <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
            <a href="{{ route('admin.barmas.index') }}" style="text-decoration: none; color: inherit; padding: 16px; display: block;">
                <p style="margin-bottom: 0; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #6b7280;">Barang Masuk</p>
                <h5 style="margin-bottom: 8px; font-weight: 700; font-size: 20px; color: #111827;">{{$totalBarmas}}</h5>
                <p style="margin-bottom: 0; color: #6b7280;">
                    <span style="color: #10b981; font-weight: 700;">+{{$todayBarmas}}</span> since last week
                </p>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(to top left, #10b981, #2dd4bf); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fa fa-sign-in" style="font-size: 24px;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Card 3 -->
    <div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
        <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
            <a href="{{ route('admin.barkel.index') }}" style="text-decoration: none; color: inherit; padding: 16px; display: block;">
                <p style="margin-bottom: 0; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #6b7280;">Barang Keluar</p>
                <h5 style="margin-bottom: 8px; font-weight: 700; font-size: 20px; color: #111827;">{{$totalBarkel}}</h5>
                <p style="margin-bottom: 0; color: #6b7280;">
                    <span style="color: #dc2626; font-weight: 700;">-{{$todayBarkel}}</span> since last week
                </p>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(to top left,#dc2626, #ea580c); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fa fa-sign-out" style="font-size: 24px;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Card 4 -->
    <div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
        <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
            <a href="{{ route('admin.laporan.index') }}" style="text-decoration: none; color: inherit; padding: 16px; display: block;">
                <p style="margin-bottom: 0; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #6b7280;">Laporan Stok</p>
                 <h5 style="margin-bottom: 8px; font-weight: 700; font-size: 20px; color: #111827;">{{$totalBarkel}}</h5>
                <p style="margin-bottom: 0; color: #6b7280;">
                    <span style="color: #dc2626; font-weight: 700;">-{{$todayBarkel}}</span> since last week
                </p>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(to top left, #f97316, #eab308); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class=" fa fa-book" style="font-size: 24px;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>

{{-- Tabel Barang Stok Minimum --}}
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
