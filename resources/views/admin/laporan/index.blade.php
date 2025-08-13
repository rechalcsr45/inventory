@extends('admin.layouts.main')
@section('content')
<div style="flex: 1 1 calc(25% - 12px); min-width: 250px;">
    <div style="position: relative; display: flex; flex-direction: column; background-color: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
        <h5 style="padding-top: 12px; padding-left: 15px;">
            <i class='fas fa-exclamation-circle me-2' style='font-size:19px;'></i>
            Filter Stok Barang
        </h5>
        <form id="filterForm" style="display: flex; gap: 12px; align-items: center; padding: 16px;">
            <select name="filter" class="form-control w-50 me-2" required>
                <option value="" disabled selected>---Filter Stok---</option>
                <option value="all">Seluruh Stok</option>
                <option value="min">Stok Minimum</option>
            </select>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </form>
    </div>
</div>

<div id="stokTable" class="widget-content widget-content-area br-8" style="margin-top: 24px; display: none;">
    <h5 style="padding-top: 12px; padding-left: 15px;">
        <i class='fas fa-book me-2' style='font-size:19px;'></i>
        Stok Barang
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
                <th class="text-center">ID Barang</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Jenis</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Satuan</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('filterForm');
        const stokTable = document.getElementById('stokTable');
        const stokTableBody = stokTable.querySelector('tbody');
        const cetakPdf = document.getElementById('cetakPdf');
        const cetakPdfButton = document.getElementById('cetakPdfButton');

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Mencegah reload

            const filter = filterForm.querySelector('select[name="filter"]').value;

            fetch(`{{ route('admin.laporan.index') }}?filter=${filter}`, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
            .then(response => response.json())
            .then(data => {
                stokTable.style.display = 'block';
                stokTableBody.innerHTML = '';

                if (data.length > 0) {
                    data.forEach((barang, index) => {
                        stokTableBody.innerHTML += `
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td class="text-center">${barang.id_brg}</td>
                                <td class="text-center">${barang.name}</td>
                                <td class="text-center">${barang.kategori ? barang.kategori.jenis : 'N/A'}</td>
                                <td class="text-center">${barang.stok}</td>
                                <td class="text-center">${barang.satuans ? barang.satuans.satuan : 'N/A'}</td>
                            </tr>
                        `;
                    });
                     cetakPdf.style.display = 'flex';
                    cetakPdfButton.href = "{{ route('admin.laporan.cetak') }}" + "?filter=" + filter;
                } else {
                    stokTableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data yang sesuai filter</td>
                        </tr>
                    `;
                     cetakPdf.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
</script>
@endpush
