<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Reservasi - BREEZO Hotel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: white;
            color: #333;
            line-height: 1.6;
        }

        .print-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .hotel-name {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .hotel-tagline {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .document-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 10px;
        }

        .content {
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #e8f4fc;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            width: 40%;
        }

        .info-value {
            color: #333;
            width: 60%;
            text-align: right;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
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
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
        }

        .price-row.total {
            border-top: 2px solid #2c3e50;
            padding-top: 10px;
            font-weight: bold;
            font-size: 16px;
            color: #2c3e50;
        }

        .notes {
            background: #f0f9ff;
            border-left: 4px solid #2c3e50;
            padding: 15px;
            margin-top: 20px;
        }

        .notes-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .notes-content {
            color: #333;
            font-size: 14px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            border-top: 2px solid #e8f4fc;
            padding-top: 20px;
            color: #999;
            font-size: 12px;
        }

        .confirmation {
            background: #d4edda;
            border-left: 4px solid #27ae60;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }

        .confirmation-text {
            color: #155724;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .confirmation-detail {
            color: #155724;
            font-size: 14px;
        }

        @media print {
            body {
                background: white;
            }
            .print-container {
                padding: 0;
            }
        }

        @media screen {
            .no-print {
                display: block;
                text-align: center;
                margin-top: 20px;
            }
            .btn-print-page {
                padding: 10px 20px;
                background: #2c3e50;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
            }
            .btn-print-page:hover {
                background: #1a252f;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <div class="hotel-name">BREEZO HOTEL</div>
            <div class="hotel-tagline">Kenyamanan Menginap Anda Adalah Prioritas Kami</div>
            <div class="document-title">Bukti Reservasi</div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Nomor Reservasi -->
            <div class="section">
                <div class="info-row">
                    <span class="info-label">Nomor Reservasi</span>
                    <span class="info-value"><strong>#{{ $reservasi->id }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Pemesanan</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->created_at)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge status-{{ $reservasi->status }}">
                            {{ ucfirst(str_replace('_', ' ', $reservasi->status)) }}
                        </span>
                    </span>
                </div>
            </div>

            <!-- Data Tamu -->
            <div class="section">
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
            <div class="section">
                <div class="section-title">🛏️ Informasi Kamar</div>
                <div class="info-row">
                    <span class="info-label">Nomor Kamar</span>
                    <span class="info-value"><strong>{{ $reservasi->kamar->nomor_kamar }}</strong></span>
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
            <div class="section">
                <div class="section-title">📅 Tanggal Menginap</div>
                <div class="info-row">
                    <span class="info-label">Check In</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->check_in)->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($reservasi->check_in)->format('l') }})</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Check Out</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($reservasi->check_out)->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($reservasi->check_out)->format('l') }})</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Malam</span>
                    <span class="info-value">
                        {{ \Carbon\Carbon::parse($reservasi->check_in)->diffInDays(\Carbon\Carbon::parse($reservasi->check_out)) }} Malam
                    </span>
                </div>
            </div>

            <!-- Rincian Harga -->
            <div class="section">
                <div class="section-title">💰 Rincian Harga</div>
                <div class="price-section">
                    @php
                        $jumlah_malam = \Carbon\Carbon::parse($reservasi->check_in)->diffInDays(\Carbon\Carbon::parse($reservasi->check_out));
                        $harga_per_malam = $reservasi->kamar->harga_per_malam;
                        $total_harga = $harga_per_malam * $jumlah_malam;
                    @endphp
                    <div class="price-row">
                        <span>Rp. {{ number_format($harga_per_malam, 0, ',', '.') }} × {{ $jumlah_malam }} malam</span>
                        <span>Rp. {{ number_format($total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row total">
                        <span>Total Harga</span>
                        <span>Rp. {{ number_format($total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            @if($reservasi->catatan)
                <div class="notes">
                    <div class="notes-title">📝 Catatan Khusus</div>
                    <div class="notes-content">{{ $reservasi->catatan }}</div>
                </div>
            @endif

            <!-- Konfirmasi -->
            <div class="confirmation">
                <div class="confirmation-text">✓ Reservasi Anda Telah Tercatat</div>
                <div class="confirmation-detail">
                    Terima kasih telah melakukan reservasi di BREEZO HOTEL. Kami telah menerima permintaan Anda dan akan menghubungi segera untuk konfirmasi lebih lanjut.
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>BREEZO HOTEL | Jl. Contoh No. 123 | Telepon: (0274) 123-4567</p>
            <p>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <div class="no-print">
        <button class="btn-print-page" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Halaman
        </button>
    </div>
</body>
</html>
