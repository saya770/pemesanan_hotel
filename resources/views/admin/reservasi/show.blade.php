<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi - Admin BREEZO Hotel</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            padding-top: 100px;
            padding-bottom: 40px;
        }

        .container-detail {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .detail-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-header h1 {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .back-btn {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            color: #1a252f;
            text-decoration: none;
        }

        .detail-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            font-weight: 700;
            font-size: 16px;
        }

        .card-body {
            padding: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 700;
            color: #2c3e50;
            width: 35%;
        }

        .info-value {
            color: #333;
            width: 65%;
            text-align: right;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #cfe2ff;
            color: #084298;
        }

        .status-checked_in {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-checked_out {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #842029;
        }

        .price-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 14px;
        }

        .price-row.total {
            border-top: 2px solid #2c3e50;
            padding-top: 15px;
            margin-top: 15px;
            font-weight: bold;
            font-size: 16px;
            color: #2c3e50;
        }

        .notes-box {
            background: #f0f9ff;
            border-left: 4px solid #2c3e50;
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
        }

        .notes-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .notes-content {
            color: #333;
            font-size: 14px;
        }

        .status-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .status-form label {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 12px;
            display: block;
        }

        .status-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .status-form select:focus {
            border-color: #2c3e50;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 12px 24px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-update {
            background: #2c3e50;
            color: white;
            flex: 1;
            min-width: 150px;
            justify-content: center;
        }

        .btn-update:hover {
            background: #1a252f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
            text-decoration: none;
            color: white;
        }

        .btn-print {
            background: #16a085;
            color: white;
        }

        .btn-print:hover {
            background: #138d75;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(22, 160, 133, 0.3);
            text-decoration: none;
            color: white;
        }


        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            text-decoration: none;
            color: white;
        }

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

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .info-row {
                flex-direction: column;
                gap: 8px;
            }

            .info-label,
            .info-value {
                width: 100%;
                text-align: left;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @include('admin.layouts.header')

    <div class="container-detail">
        <!-- Back Link -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('admin.reservasi.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Reservasi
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

        <!-- Detail Header -->
        <div class="detail-header">
            <h1>📋 Detail Reservasi #{{ $reservasi->id }}</h1>
            <span class="status-badge status-{{ $reservasi->status }}">
                {{ ucfirst(str_replace('_', ' ', $reservasi->status)) }}
            </span>
        </div>

        <!-- Data Tamu -->
        <div class="detail-card">
            <div class="card-header">👤 Informasi Tamu</div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $reservasi->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $reservasi->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor Telepon</span>
                    <span class="info-value">{{ $reservasi->telepon }}</span>
                </div>
            </div>
        </div>

        <!-- Informasi Kamar -->
        <div class="detail-card">
            <div class="card-header">🛏️ Informasi Kamar</div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Nomor Kamar</span>
                    <span class="info-value"><strong>{{ $reservasi->kamar->nomor_kamar }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipe Kamar</span>
                    <span class="info-value">{{ $reservasi->kamar->tipe_kamar }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Harga Per Malam</span>
                    <span class="info-value">Rp. {{ number_format($reservasi->kamar->harga_per_malam, 0, ',', '.') }}</span>
                </div>
                @if($reservasi->kamar->fasilitas && is_array($reservasi->kamar->fasilitas))
                    <div class="info-row">
                        <span class="info-label">Fasilitas</span>
                        <span class="info-value">{{ implode(', ', $reservasi->kamar->fasilitas) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tanggal Menginap -->
        <div class="detail-card">
            <div class="card-header">📅 Tanggal Menginap</div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Check In</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->check_in)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Check Out</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->check_out)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Malam</span>
                    <span class="info-value">
                        {{ \Carbon\Carbon::parse($reservasi->check_in)->diffInDays(\Carbon\Carbon::parse($reservasi->check_out)) }} Malam
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Pemesanan</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->created_at)->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Rincian Harga -->
        <div class="detail-card">
            <div class="card-header">💰 Rincian Harga</div>
            <div class="card-body">
                @php
                    $jumlah_malam = \Carbon\Carbon::parse($reservasi->check_in)->diffInDays(\Carbon\Carbon::parse($reservasi->check_out));
                    $harga_per_malam = $reservasi->kamar->harga_per_malam;
                    $total_harga = $harga_per_malam * $jumlah_malam;
                @endphp
                <div class="price-section">
                    <div class="price-row">
                        <span>Rp. {{ number_format($harga_per_malam, 0, ',', '.') }}</span>
                        <span>Harga per malam</span>
                    </div>
                    <div class="price-row">
                        <span>{{ $jumlah_malam }} malam</span>
                        <span>Jumlah malam</span>
                    </div>
                    <div class="price-row total">
                        <span>Total Harga</span>
                        <span>Rp. {{ number_format($total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($reservasi->catatan)
                    <div class="notes-box">
                        <div class="notes-title">📝 Catatan Khusus</div>
                        <div class="notes-content">{{ $reservasi->catatan }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Status Update Form -->
        <div class="detail-card">
            <div class="card-header">🔄 Ubah Status Reservasi</div>
            <div class="card-body">
                <form action="{{ route('admin.reservasi.updateStatus', $reservasi) }}" method="POST">
                    @csrf
                    <label for="status">Pilih Status Baru:</label>
                    <select name="status" id="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="pending" {{ $reservasi->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $reservasi->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="checked_in" {{ $reservasi->status === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                        <option value="checked_out" {{ $reservasi->status === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                        <option value="cancelled" {{ $reservasi->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn-action btn-update">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('admin.reservasi.print', $reservasi) }}" class="btn-action btn-print" target="_blank">
                <i class="fas fa-print"></i> Cetak Bukti
            </a>
            <form action="{{ route('admin.reservasi.destroy', $reservasi) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete">
                    <i class="fas fa-trash"></i> Hapus Reservasi
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
