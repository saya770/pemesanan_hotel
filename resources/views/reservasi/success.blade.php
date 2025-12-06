<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Reservasi - BREEZO Hotel</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        .success-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .success-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .success-header {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .success-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .success-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .success-content {
            padding: 40px;
        }

        .bukti-container {
            background: white;
            border: 2px dashed #e0e0e0;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .bukti-header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .hotel-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .bukti-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            border-bottom: 2px solid #e8f4fc;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #2c3e50;
            font-weight: 700;
            text-align: right;
        }

        .btn-group-action {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-action {
            flex: 1;
            min-width: 200px;
            padding: 12px 20px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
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

        .btn-back {
            background: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(149, 165, 166, 0.3);
            text-decoration: none;
            color: white;
        }

        .info-box {
            background: #e8f4fc;
            border-left: 4px solid #2c3e50;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .info-box-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .info-box-text {
            color: #333;
            font-size: 14px;
        }

        .no-print {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .success-header {
                padding: 30px 20px;
            }

            .success-title {
                font-size: 24px;
            }

            .success-icon {
                font-size: 48px;
            }

            .success-content {
                padding: 20px;
            }

            .bukti-container {
                padding: 20px;
            }

            .btn-action {
                min-width: auto;
                flex: 1;
            }

            .btn-group-action {
                flex-direction: column;
            }
        }

        @media print {
            body {
                background: white;
            }

            .success-card {
                box-shadow: none;
                border: none;
            }

            .success-header {
                background: white;
                color: #2c3e50;
                border-bottom: 3px solid #2c3e50;
            }

            .no-print {
                display: none !important;
            }

            .bukti-container {
                border: 1px solid #2c3e50;
            }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="success-container">
        <div class="success-card">
            <!-- Success Header -->
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="success-title">Reservasi Berhasil!</div>
                <div class="success-subtitle">Terima kasih telah melakukan pemesanan di BREEZO Hotel</div>
            </div>

            <!-- Success Content -->
            <div class="success-content">
                <!-- Info Box -->
                <div class="info-box">
                    <div class="info-box-title">📌 Informasi Penting</div>
                    <div class="info-box-text">
                        Reservasi Anda telah berhasil dicatat. Tim kami akan segera menghubungi Anda untuk konfirmasi dan detail lebih lanjut. Simpan bukti reservasi ini untuk keperluan check-in.
                    </div>
                </div>

                <!-- Bukti Reservasi -->
                <div class="bukti-container">
                    <div class="bukti-header">
                        <div class="hotel-name">BREEZO HOTEL</div>
                        <div class="bukti-title">Bukti Reservasi</div>
                    </div>

                    <!-- Nomor Reservasi -->
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">Nomor Reservasi</span>
                            <span class="info-value">#{{ $reservasi->id }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tanggal Pemesanan</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->created_at)->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status</span>
                            <span class="info-value" style="color: #27ae60;">Pending Konfirmasi</span>
                        </div>
                    </div>

                    <!-- Data Tamu -->
                    <div class="info-section">
                        <div class="section-title">📋 Data Tamu</div>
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

                    <!-- Informasi Kamar -->
                    <div class="info-section">
                        <div class="section-title">🛏️ Informasi Kamar</div>
                        <div class="info-row">
                            <span class="info-label">Nomor Kamar</span>
                            <span class="info-value">{{ $reservasi->kamar->nomor_kamar }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tipe Kamar</span>
                            <span class="info-value">{{ $reservasi->kamar->tipe_kamar }}</span>
                        </div>
                        @if($reservasi->kamar->fasilitas && is_array($reservasi->kamar->fasilitas))
                            <div class="info-row">
                                <span class="info-label">Fasilitas</span>
                                <span class="info-value">{{ implode(', ', $reservasi->kamar->fasilitas) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Tanggal Menginap -->
                    <div class="info-section">
                        <div class="section-title">📅 Tanggal Menginap</div>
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
                    </div>

                    <!-- Rincian Harga -->
                    <div class="info-section">
                        <div class="section-title">💰 Rincian Harga</div>
                        @php
                            $jumlah_malam = \Carbon\Carbon::parse($reservasi->check_in)->diffInDays(\Carbon\Carbon::parse($reservasi->check_out));
                            $harga_per_malam = $reservasi->kamar->harga_per_malam;
                            $total_harga = $harga_per_malam * $jumlah_malam;
                        @endphp
                        <div class="info-row">
                            <span class="info-label">Rp. {{ number_format($harga_per_malam, 0, ',', '.') }} × {{ $jumlah_malam }} malam</span>
                            <span class="info-value">Rp. {{ number_format($total_harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="info-row" style="border-top: 2px solid #2c3e50; padding-top: 12px; margin-top: 12px;">
                            <span class="info-label" style="font-size: 16px;">Total Harga</span>
                            <span class="info-value" style="font-size: 16px;">Rp. {{ number_format($total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Catatan -->
                    @if($reservasi->catatan)
                        <div class="info-section">
                            <div class="section-title">📝 Catatan Khusus</div>
                            <div style="color: #333; font-size: 14px; padding: 12px; background: #f9f9f9; border-radius: 4px;">
                                {{ $reservasi->catatan }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="no-print">
                    <a href="{{ route('reservasi.print', $reservasi) }}" class="btn-action btn-print" target="_blank">
                        <i class="fas fa-print"></i> Cetak Bukti
                    </a>
                    <a href="{{ route('kamar.list') }}" class="btn-action btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Kamar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
