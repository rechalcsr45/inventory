@extends('admin.layouts.main')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Transaksi</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.barmas.index')}}" style="color: rgb(112, 112, 112)">Barang Masuk</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Create</li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing mt-3">
        <div class="widget-content widget-content-area br-8 p-3">
            <form class="row g-3 needs-validation" method="POST" action="{{ route('admin.barmas.store') }}">
                @csrf
                <div class="col-md-6">
                    <label for="id_transaksi" class="form-label">ID Transaksi</label>
                    <input type="text" name="id_transaksi" id="id_transaksi" class="form-control" value="{{ $idTransaksi }}" readonly />
                </div>
                
                <div class="col-md-6">
                    <label for="id_brg" class="form-label">Nama Barang</label>
                    <select name="id_brg" id="id_brg" class="form-control" required>
                        <option value="" disabled selected>---Pilih Barang---</option>
                        @foreach ($barang as $data)
                            <option value="{{ $data->id }}" data-stok="{{ $data->stok }}">
                                {{ $data->id_brg }} {{ $data->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required />
                </div>

                <div class="col-md-6">
                    <label for="stok_awal" class="form-label">Stok Awal</label>
                    <input type="number" name="stok_awal" id="stok_awal" class="form-control" readonly />
                </div>

                <div class="col-md-6">
                    <label for="jumlah_masuk" class="form-label">Jumlah Masuk</label>
                    <input type="number" name="jumlah_masuk" id="jumlah_masuk" class="form-control" min="1" required />
                </div>
                
                <div class="col-md-6">
                    <label for="total_stok" class="form-label">Jumlah Stok Setelah Masuk</label>
                    <input type="number" name="total_stok" id="total_stok" class="form-control" readonly />
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script --}}
<script>
    // Auto isi stok_awal saat pilih barang
    document.getElementById('id_brg').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var stok = selectedOption.getAttribute('data-stok') || 0;
        document.getElementById('stok_awal').value = stok;
        calculateTotal();
    });

    // Hitung otomatis total_stok
    document.getElementById('jumlah_masuk').addEventListener('input', function() {
        calculateTotal();
    });

    function calculateTotal() {
        var stokAwal = parseInt(document.getElementById('stok_awal').value) || 0;
        var jumlahMasuk = parseInt(document.getElementById('jumlah_masuk').value) || 0;
        document.getElementById('total_stok').value = stokAwal + jumlahMasuk;
    }
</script>
@endsection
