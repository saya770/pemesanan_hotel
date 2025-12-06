<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - BREEZO Hotel</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset untuk main content agar tidak mengganggu header */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }
        
        .main-content {
            padding: 20px;
            min-height: calc(100vh - 80px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Rooms Grid */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        /* Room Card - SEDERHANA TANPA ANIMASI */
        .room-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            height: 100%;
        }
        
        /* Room Image */
        .room-image-wrapper {
            height: 180px;
            background-color: #e0e0e0;
            position: relative;
            overflow: hidden;
        }
        
        .room-main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .room-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ccc;
            color: #666;
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Room Info */
        .room-info {
            padding: 20px;
        }
        
        /* Room Number */
        .room-number-section {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        
        .room-number {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin: 0;
        }
        
        .room-type-badge {
            display: inline-block;
            background: #e8f4fc;
            color: #2c3e50;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        
        /* Facilities */
        .room-facilities-section {
            margin-bottom: 15px;
        }
        
        .facilities-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        
        .facility-item {
            background: #e8f4fc;
            padding: 8px 4px;
            text-align: center;
            font-size: 11px;
            border-radius: 4px;
            color: #2c3e50;
            min-height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .facility-item.empty {
            background: #f0f0f0;
            height: 30px;
        }
        
        /* Price */
        .room-price-section {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px 0;
            background: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
        }
        
        .price-text {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            margin: 0;
        }
        
        /* Reservation Button - SEDERHANA */
        .reservation-btn {
            display: block;
            width: 100%;
            background: #2c3e50;
            color: white;
            border: none;
            padding: 10px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px;
            grid-column: 1 / -1;
        }
        
        .empty-text {
            font-size: 18px;
            color: #666;
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            background: #2c3e50;
            color: white;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
            padding: 15px 20px;
        }

        .modal-title {
            font-weight: 600;
            font-size: 18px;
        }

        .modal-header .close {
            color: white;
            opacity: 0.8;
            font-size: 24px;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 12px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
        }

        .modal-footer {
            border-top: 1px solid #ddd;
            padding: 15px 20px;
        }

        .alert-info {
            background-color: #e8f4fc;
            border: 1px solid #b3dfe8;
            color: #2c3e50;
            border-radius: 4px;
            padding: 10px;
            font-size: 14px;
        }

        .btn-primary {
            background-color: #2c3e50;
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 4px;
        }

        .btn-secondary {
            background-color: #95a5a6;
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 4px;
        }

        .btn-success {
            background-color: #27ae60;
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 4px;
        }

        /* Receipt/Bukti Reservasi Styles */
        .receipt-container {
            display: none;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .receipt-header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .receipt-header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 28px;
        }

        .receipt-header p {
            color: #666;
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .receipt-info {
            margin-bottom: 30px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ddd;
        }

        .info-label {
            font-weight: 600;
            color: #333;
            flex: 1;
        }

        .info-value {
            color: #2c3e50;
            flex: 2;
            text-align: right;
            font-weight: 600;
        }

        .receipt-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 30px;
        }

        .receipt-details h3 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .receipt-footer {
            text-align: center;
            border-top: 2px solid #2c3e50;
            padding-top: 20px;
            margin-top: 30px;
        }

        .receipt-footer p {
            color: #666;
            font-size: 12px;
            margin: 5px 0;
        }

        .print-btn {
            margin-top: 20px;
            padding: 10px 30px;
            font-size: 16px;
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            
            .receipt-container, .receipt-container * {
                visibility: visible;
            }
            
            .receipt-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100%;
                box-shadow: none;
                padding: 20px;
            }
            
            .print-btn, .no-print {
                display: none !important;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .rooms-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 15px;
            }
            
            .room-image-wrapper {
                height: 160px;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }
            
            .rooms-grid {
                grid-template-columns: 1fr;
            }
            
            .room-image-wrapper {
                height: 150px;
            }
            
            .modal-dialog {
                margin: 10px;
            }
            
            .receipt-container {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    @include('layouts.header')
    <main class="main-content">
        <div class="container">
            <!-- Kamar Grid -->
            <div class="rooms-grid">
                @forelse($kamars as $kamar)
                <div class="room-card-wrapper">
                    <div class="room-card">
                        <!-- Gambar Kamar -->
                        <div class="room-image-wrapper">
                            @if($kamar->image_path)
                                <img src="{{ asset('storage/' . $kamar->image_path) }}" 
                                     alt="Kamar {{ $kamar->nomor_kamar }}"
                                     class="room-main-image">
                            @else
                                <div class="room-image-placeholder">
                                    GAMBAR
                                </div>
                            @endif
                        </div>

                        <!-- Room Info -->
                        <div class="room-info">
                            <!-- Nomor & Tipe Kamar -->
                            <div class="room-number-section">
                                <div>
                                    <p class="room-number">{{ $kamar->nomor_kamar }}</p>
                                </div>
                                <span class="room-type-badge">{{ $kamar->tipe_kamar }}</span>
                            </div>

                            <!-- Fasilitas -->
                            <div class="room-facilities-section">
                                <div class="facilities-list">
                                    @if($kamar->fasilitas && is_array($kamar->fasilitas))
                                        @foreach(array_slice($kamar->fasilitas, 0, 4) as $fasilitas)
                                            <span class="facility-item">{{ $fasilitas }}</span>
                                        @endforeach
                                        @if(count($kamar->fasilitas) < 4)
                                            @for($i = count($kamar->fasilitas); $i < 4; $i++)
                                                <span class="facility-item empty"></span>
                                            @endfor
                                        @endif
                                    @else
                                        <span class="facility-item empty"></span>
                                        <span class="facility-item empty"></span>
                                        <span class="facility-item empty"></span>
                                        <span class="facility-item empty"></span>
                                    @endif
                                </div>
                            </div>

                            <!-- Harga -->
                            <div class="room-price-section">
                                <div class="price-text">Rp. {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</div>
                            </div>

                            <!-- Tombol Reservasi -->
                            <a href="{{ route('reservasi.create', $kamar) }}" class="reservation-btn">
                                RESERVASI
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <p class="empty-text">Tidak ada kamar tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Receipt/Bukti Reservasi (hidden by default) -->
    <div class="receipt-container" id="receiptContainer">
        <div class="receipt-header">
            <h1><i class="fas fa-hotel"></i> BREEZO HOTEL</h1>
            <p>Jl. Contoh No. 123, Kota, Indonesia</p>
            <p>Telp: (021) 1234-5678 | Email: info@breezohotel.com</p>
        </div>
        
        <div class="receipt-info">
            <div class="info-row">
                <span class="info-label">No. Reservasi:</span>
                <span class="info-value" id="receiptNo">#{{ date('Ymd') }}-001</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Reservasi:</span>
                <span class="info-value" id="receiptDate">{{ date('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value" style="color: #27ae60; font-weight: bold;">DIPESAN</span>
            </div>
        </div>
        
        <div class="receipt-details">
            <h3>Detail Reservasi</h3>
            <div class="info-row">
                <span class="info-label">Nama Pemesan:</span>
                <span class="info-value" id="customerName">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value" id="customerEmail">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Telepon:</span>
                <span class="info-value" id="customerPhone">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kamar:</span>
                <span class="info-value" id="roomNumber">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipe Kamar:</span>
                <span class="info-value" id="roomType">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check In:</span>
                <span class="info-value" id="checkInDate">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check Out:</span>
                <span class="info-value" id="checkOutDate">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Durasi:</span>
                <span class="info-value" id="stayDuration">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Harga per Malam:</span>
                <span class="info-value" id="pricePerNight">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Total Biaya:</span>
                <span class="info-value" style="color: #e74c3c; font-size: 18px;" id="totalPrice">-</span>
            </div>
            <div class="info-row">
                <span class="info-label">Catatan:</span>
                <span class="info-value" id="reservationNotes">-</span>
            </div>
        </div>
        
        <div class="receipt-footer">
            <p>Terima kasih telah memilih BREEZO Hotel</p>
            <p>Harap tunjukkan bukti reservasi ini saat check-in</p>
            <p>Reservasi ini berlaku sampai tanggal check-in</p>
            <button type="button" class="btn btn-success print-btn" onclick="printReceipt()">
                <i class="fas fa-print"></i> Cetak Bukti Reservasi
            </button>
            <button type="button" class="btn btn-secondary print-btn" onclick="closeReceipt()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap Bundle (termasuk Popper) -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Tangani submit form reservasi
            $('form[id^="formReservasi"]').on('submit', function(e) {
                e.preventDefault();
                
                // Ambil data dari form
                const form = $(this);
                const formData = form.serializeArray();
                const data = {};
                
                // Konversi form data ke object
                formData.forEach(item => {
                    data[item.name] = item.value;
                });
                
                // Simulasikan reservasi berhasil
                showReceipt(data);
                
                // Tutup modal
                const modalId = form.closest('.modal').attr('id');
                $('#' + modalId).modal('hide');
            });
        });

        function showReceipt(data) {
            // Hitung durasi menginap
            const checkIn = new Date(data.check_in);
            const checkOut = new Date(data.check_out);
            const diffTime = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Hitung total biaya
            const pricePerNight = parseFloat(data.kamar_harga);
            const totalPrice = diffDays * pricePerNight;
            
            // Format tanggal
            const formatDate = (dateString) => {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            };
            
            // Isi data ke receipt
            $('#receiptNo').text('#RES-' + new Date().getTime());
            $('#receiptDate').text(new Date().toLocaleString('id-ID'));
            $('#customerName').text(data.nama);
            $('#customerEmail').text(data.email);
            $('#customerPhone').text(data.telepon);
            $('#roomNumber').text('Kamar ' + data.kamar_nomor);
            $('#roomType').text(data.kamar_tipe);
            $('#checkInDate').text(formatDate(data.check_in));
            $('#checkOutDate').text(formatDate(data.check_out));
            $('#stayDuration').text(diffDays + ' malam');
            $('#pricePerNight').text('Rp. ' + pricePerNight.toLocaleString('id-ID'));
            $('#totalPrice').text('Rp. ' + totalPrice.toLocaleString('id-ID'));
            $('#reservationNotes').text(data.catatan || 'Tidak ada catatan');
            
            // Tampilkan receipt
            $('#receiptContainer').fadeIn();
            
            // Scroll ke receipt
            $('html, body').animate({
                scrollTop: $('#receiptContainer').offset().top
            }, 500);
        }

        function printReceipt() {
            window.print();
        }

        function closeReceipt() {
            $('#receiptContainer').fadeOut();
            
            // Tampilkan pesan konfirmasi
            alert('Reservasi berhasil! Bukti reservasi telah disimpan.');
            
            // Di sini Anda bisa mengirim data ke server
            // Contoh: simpan reservasi ke database
            console.log('Data reservasi telah disimpan.');
            
            // Redirect atau refresh halaman jika perlu
            // window.location.reload();
        }
    </script>
</body>
</html>