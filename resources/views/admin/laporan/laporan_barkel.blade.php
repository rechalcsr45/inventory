@extends('admin.layouts.main')
@section('content')
<div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
    <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
        <h5 style="padding-top: 12px; padding-left: 15px;">
            <i class='fas fa-exclamation-circle me-2' style='font-size:19px;'></i>
            Filter Barang Keluar
        </h5>
        <form id="filterForm" style="padding-top: 12px; padding-left: 15px;" method="GET" class="me-2">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="tgl_awal">Tanggal Awal:</label>
                    <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                </div>
                <div class="col-md-4">
                    <label for="tgl_akhir">Tanggal Akhir:</label>
                    <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-primary" id="btnFilter">Tampilkan</button>
                </div>
            </div>
        </form>
    </div>

    <div id="stokTable" class="widget-content widget-content-area br-8" style="margin-top: 24px; display: none;">
        <h5 style="padding-top: 12px; padding-left: 15px;">
            <i class='fas fa-book me-2' style='font-size:19px;'></i>
            Barang Keluar
        </h5>
        <div id="cetakPdf" style="display: none; justify-content: flex; padding: 10px 15px;">
            <a id="cetakPdfButton" href="#" target="_blank" class="btn btn-danger">
                <i class="fas fa-file-pdf me-2"></i> Cetak PDF
            </a>
        </div>
        <table id="zero-config" class="table dt-table-hover">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">ID Transaksi</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Jumlah Keluar</th>                
                </tr>
            </thead>
            <tbody id="stokTableBody">
                <tr>
                    <td colspan="5" class="text-center">Silakan pilih tanggal untuk menampilkan data.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
   document.getElementById('btnFilter').addEventListener('click', function() {
    const tgl_awal = document.getElementById('tgl_awal').value;
    const tgl_akhir = document.getElementById('tgl_akhir').value;

    if (!tgl_awal || !tgl_akhir) {
        alert("Harap pilih tanggal awal dan akhir.");
        return;
    }

    // Kirim parameter tanggal sebagai query string
    fetch(`{{ route('admin.laporan.laporan_barkel') }}?tgl_awal=${tgl_awal}&tgl_akhir=${tgl_akhir}`, {
        method: "GET",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Accept": "application/json",
            "Content-Type": "application/json"
        },
    })
    .then(response => response.json())
    .then(data => {
        const stokTable = document.getElementById('stokTable');
        const stokTableBody = document.getElementById('stokTableBody');
        const cetakPdfButton = document.getElementById('cetakPdfButton');
        const cetakPdf = document.getElementById('cetakPdf'); // Perbaiki typo di sini

        stokTable.style.display = 'block';
        stokTableBody.innerHTML = '';

        if (data.length > 0) {
            data.forEach((barang, index) => {
                stokTableBody.innerHTML += `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${barang.id_transaksi}</td>
                        <td class="text-center">${barang.barang ? barang.barang.name : 'Barang tidak ditemukan'}</td>
                        <td class="text-center">${barang.tanggal}</td>
                        <td class="text-center">${barang.jumlah_keluar}</td>
                    </tr>
                `;
            });
            cetakPdf.style.display = 'flex';
            cetakPdfButton.href = "{{ route('admin.laporan.barkel_pdf') }}?tgl_awal=" + tgl_awal + "&tgl_akhir=" + tgl_akhir;
        } else {
            stokTableBody.innerHTML = `<tr><td colspan="5" class="text-center">Tidak ada data yang sesuai filter</td></tr>`;
            cetakPdf.style.display = 'none';
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
</script>
@endpush
