<body>
    @include('admin.layouts.header')
    
    <main class="main-content">
        <div class="container-fluid">
            <div class="content-wrapper">
                <!-- Header dengan tombol Tambah -->
                <div class="page-header">
                    <a href="{{ route('admin.reservasi.export') }}" class="btn btn-primary btn-add">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>

                <!-- Alerts -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Tabel Reservasi -->
                <div class="card table-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-header">
                                    <tr>
                                        <th width="8%" class="border-right">No</th>
                                        <th width="10%" class="border-right">ID</th>
                                        <th width="12%" class="border-right">Kamar</th>
                                        <th width="14%" class="border-right">Nama Tamu</th>
                                        <th width="14%" class="border-right">Email</th>
                                        <th width="12%" class="border-right">Telepon</th>
                                        <th width="10%" class="border-right">Check In</th>
                                        <th width="10%" class="border-right">Check Out</th>
                                        <th width="10%" class="border-right">Status</th>
                                        <th width="18%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reservasis as $reservasi)
                                    <tr class="data-row">
                                        <td class="text-center border-right">{{ $loop->iteration }}</td>
                                        <td class="text-center border-right">
                                            <span class="badge badge-info">#{{ $reservasi->id }}</span>
                                        </td>
                                        <td class="text-center border-right">
                                            {{ $reservasi->kamar->nomor_kamar }}<br>
                                            <small style="color: #999;">{{ $reservasi->kamar->tipe_kamar }}</small>
                                        </td>
                                        <td class="text-center border-right">{{ $reservasi->nama }}</td>
                                        <td class="text-center border-right">
                                            <small>{{ $reservasi->email }}</small>
                                        </td>
                                        <td class="text-center border-right">{{ $reservasi->telepon }}</td>
                                        <td class="text-center border-right">
                                            {{ \Carbon\Carbon::parse($reservasi->check_in)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-center border-right">
                                            {{ \Carbon\Carbon::parse($reservasi->check_out)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-center border-right">
                                            <span class="badge badge-{{ $reservasi->status }}">
                                                <i class="fas fa-circle"></i> {{ ucfirst(str_replace('_', ' ', $reservasi->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <a href="{{ route('admin.reservasi.show', $reservasi) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <a href="{{ route('admin.reservasi.print', $reservasi) }}" class="btn btn-sm btn-success" title="Cetak Bukti" target="_blank">
                                                    <i class="fas fa-print"></i> Cetak
                                                </a>
                                                <form action="{{ route('admin.reservasi.destroy', $reservasi) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(this);" title="Hapus Reservasi">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="empty-state">
                                            <i class="fas fa-inbox"></i> Belum ada reservasi
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                @if($reservasis->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $reservasis->links() }}
                </div>
                @endif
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

        .btn-info {
            background-color: var(--info-color);
            color: white !important;
            border: none;
        }

        .btn-info:hover {
            background-color: #138d75;
            color: white !important;
        }

        .btn-success {
            background-color: var(--success-color);
            color: white !important;
            border: none;
        }

        .btn-success:hover {
            background-color: #229954;
            color: white !important;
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

        /* ===== ALERT STYLES ===== */
        .alert {
            border-radius: 6px;
            margin-bottom: 20px;
            border: none;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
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

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-confirmed {
            background: #cfe2ff;
            color: #084298;
        }

        .badge-checked_in {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-checked_out {
            background: #e2e3e5;
            color: #383d41;
        }

        .badge-cancelled {
            background: #f8d7da;
            color: #842029;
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

        /* ===== PAGINATION ===== */
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }

        .page-link {
            color: #2c3e50;
            border: 1px solid #e0e0e0;
        }

        .page-link:hover {
            color: #fff;
            background: #2c3e50;
            border-color: #2c3e50;
        }

        .page-item.active .page-link {
            background: #2c3e50;
            border-color: #2c3e50;
        }
    </style>
<script>
    function confirmDelete(button) {
        if (confirm('Apakah Anda yakin ingin menghapus data reservasi ini?')) {
            button.closest('form').submit();
        }
    }
</script>
</body>
