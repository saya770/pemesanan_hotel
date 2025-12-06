<body>
    @include('admin.layouts.header')
    
    <main class="main-content">
        <div class="container-fluid">
            <div class="content-wrapper">
                <!-- Header dengan tombol Tambah -->
                <div class="page-header">
                    <a href="{{ url('/admin/kamar/create') }}" class="btn btn-primary btn-add">
                        <i class="fas fa-plus"></i> Tambah Kamar
                    </a>
                </div>

                <!-- Tabel Data Kamar -->
                <div class="card table-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-header">
                                    <tr>
                                        <th width="5%" class="border-right">No</th>
                                        <th width="15%" class="border-right">Gambar</th>
                                        <th width="10%" class="border-right">Nomor</th>
                                        <th width="5%" class="border-right">Tipe</th>
                                        <th width="12%" class="border-right">Harga</th>
                                        <th width="18%" class="border-right">Fasilitas</th>
                                        <th width="10%" class="border-right">Status</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kamars as $kamar)
                                    <tr class="data-row">
                                        <td class="text-center border-right">{{ $loop->iteration }}</td>
                                        <td class="text-center border-right">
                                            @if($kamar->image_path)
                                                <div class="image-thumbnail">
                                                    <img src="{{ asset('storage/' . $kamar->image_path) }}" alt="{{ $kamar->nomor_kamar }}" class="room-image">
                                                </div>
                                            @else
                                                <div class="image-placeholder">
                                                    <i class="fas fa-image"></i><br>
                                                    <small>Tidak ada gambar</small>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center border-right">
                                            <span class="badge badge-info">{{ $kamar->nomor_kamar }}</span>
                                        </td>
                                        <td class="text-center border-right">{{ $kamar->tipe_kamar }}</td>
                                        <td class="text-center border-right">
                                            <strong>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</strong>
                                        </td>
                                        <td class="text-center border-right">
                                            @if($kamar->fasilitas && is_array($kamar->fasilitas))
                                                <div class="facilities">
                                                    @foreach($kamar->fasilitas as $fasilitas)
                                                        <span class="badge badge-secondary">{{ $fasilitas }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center border-right">
                                            <span class="badge badge-{{ $kamar->status === 'tersedia' ? 'success' : ($kamar->status === 'terisi' ? 'danger' : 'warning') }}">
                                                <i class="fas fa-circle"></i> {{ ucfirst($kamar->status) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-sm btn-warning" title="Edit Kamar">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(this);" title="Hapus Kamar">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="fas fa-inbox"></i> Tidak ada data kamar
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<style>
    /* ===== VARIABLES ===== */
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #2c3e50;
        --success-color: #27ae60;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
        --info-color: #16a085;
        --light-bg: #f8f9fa;
        --border-color: #e0e0e0;
        --table-border: #dee2e6;
        --text-color: #333;
        --text-muted: #7f8c8d;
    }

    /* ===== GLOBAL STYLES ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    body {
        background-color: var(--light-bg);
        color: var(--text-color);
        overflow-x: hidden;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
        padding: 30px 0;
        min-height: calc(100vh - 80px);
    }

    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 0 10px;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--secondary-color);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: var(--primary-color);
    }

    /* ===== BUTTON STYLES ===== */
    .btn-add {
        background: #2c3e50;
        color: white !important;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-add:hover {
        background: #34495e;
        color: white !important;
        text-decoration: none;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
    }

    .btn-warning {
        background-color: var(--warning-color);
        color: white !important;
        border: none;
    }

    .btn-warning:hover {
        background-color: #e67e22;
        color: white !important;
    }

    .btn-danger {
        background-color: var(--danger-color);
        color: white !important;
        border: none;
    }

    .btn-danger:hover {
        background-color: #c0392b;
        color: white !important;
    }

    /* ===== CARD STYLES ===== */
    .table-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        background-color: white;
    }

    .table-card .card-body {
        padding: 0;
    }

    /* ===== TABLE STYLES ===== */
    .table-responsive {
        border-radius: 10px;
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .table-header {
        background: var(--secondary-color);
        color: white;
    }

    /* ===== SEKAT ANTAR KOLOM ===== */
    .table-header th {
        padding: 18px 15px;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
        border: none;
        position: relative;
    }

    /* Border/garis pemisah antar kolom di header */
    .table-header th.border-right {
        border-right: 2px solid rgba(255, 255, 255, 0.2) !important;
    }

    /* Border/garis pemisah antar kolom di body */
    .table tbody td.border-right {
        border-right: 1px solid var(--table-border) !important;
    }

    /* Border untuk baris */
    .table tbody td {
        padding: 16px 15px;
        vertical-align: middle;
        font-size: 0.95rem;
        border-bottom: 1px solid var(--border-color);
    }

    /* Hapus border bawah di baris terakhir */
    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Border untuk kolom terakhir header (tanpa border kanan) */
    .table-header th:last-child {
        border-right: none !important;
    }

    /* Border untuk kolom terakhir body (tanpa border kanan) */
    .table tbody td:last-child {
        border-right: none !important;
    }

    /* Hover effect */
    .table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Styling untuk baris kosong */
    .data-row.empty-state {
        text-align: center;
    }

    /* ===== IMAGE STYLES ===== */
    .image-thumbnail {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        min-height: 80px;
    }

    .room-image {
        width: 100%;
        height: auto;
        max-width: 120px;
        max-height: 80px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 80px;
        background: linear-gradient(135deg, #ecf0f1, #d5dbdb);
        border-radius: 6px;
        color: #95a5a6;
        font-size: 1.5rem;
    }

    .image-placeholder small {
        font-size: 0.7rem;
        margin-top: 4px;
        color: #7f8c8d;
    }

    /* ===== BADGE STYLES ===== */
    .badge {
        padding: 6px 12px;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 20px;
        display: inline-block;
    }

    .badge-info {
        background-color: var(--info-color);
        color: white;
    }

    .badge-secondary {
        background-color: #95a5a6;
        color: white;
        margin: 2px 4px 2px 0;
    }

    .badge-success {
        background-color: var(--success-color);
        color: white;
    }

    .badge-danger {
        background-color: var(--danger-color);
        color: white;
    }

    .badge-warning {
        background-color: var(--warning-color);
        color: white;
    }

    .facilities {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .action-buttons form {
        display: inline;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px !important;
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .empty-state i {
        display: block;
        font-size: 3rem;
        margin-bottom: 15px;
        color: var(--border-color);
    }

    /* ===== TEXT UTILITIES ===== */
    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .text-muted {
        color: var(--text-muted);
    }
</style>
<script>
    function confirmDelete(button) {
        if (confirm('Apakah Anda yakin ingin menghapus data kamar ini?')) {
            button.closest('form').submit();
        }
    }
</script>
</body>