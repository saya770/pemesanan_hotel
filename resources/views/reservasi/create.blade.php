<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Reservasi - BREEZO Hotel</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            background: url('/gambar/6.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            padding-top: 100px;
            padding-bottom: 40px;
        }

        .reservasi-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .reservasi-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
        }

        .reservasi-header h1 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .room-info-box {
            background: linear-gradient(135deg, #e8f4fc 0%, #f0f9ff 100%);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #2c3e50;
        }

        .room-info-box h4 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 16px;
        }

        .room-info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .room-info-row:last-child {
            border-bottom: none;
        }

        .room-info-label {
            color: #666;
            font-weight: 600;
            font-size: 13px;
        }

        .room-info-value {
            color: #2c3e50;
            font-weight: 700;
            text-align: right;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 0.9rem;
            font-family: 'Poppins', Arial, sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .invalid-feedback {
            display: block;
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .btn-group-reservasi {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-reservasi {
            flex: 1;
            padding: 12px;
            font-weight: 700;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Poppins', Arial, sans-serif;
        }

        .btn-reservasi-submit {
            background: #2c3e50;
            color: white;
        }

        .btn-reservasi-submit:hover {
            background: #1a252f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
        }

        .btn-reservasi-cancel {
            background: #95a5a6;
            color: white;
        }

        .btn-reservasi-cancel:hover {
            background: #7f8c8d;
            text-decoration: none;
            color: white;
        }

        .alert {
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #1a252f;
            text-decoration: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .reservasi-container {
                margin: 20px;
                padding: 25px;
            }

            .reservasi-header h1 {
                font-size: 22px;
            }

            .btn-group-reservasi {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="reservasi-container">
        <a href="{{ route('kamar.list') }}" class="back-link">← Kembali ke Daftar Kamar</a>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Sukses!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="reservasi-header">
            <h1>Form Reservasi Kamar</h1>
        </div>

        <!-- Info Kamar -->
        <div class="room-info-box">
            <h4>📋 Informasi Kamar</h4>
            <div class="room-info-row">
                <span class="room-info-label">Nomor Kamar</span>
                <span class="room-info-value">{{ $kamar->nomor_kamar }}</span>
            </div>
            <div class="room-info-row">
                <span class="room-info-label">Tipe Kamar</span>
                <span class="room-info-value">{{ $kamar->tipe_kamar }}</span>
            </div>
            <div class="room-info-row">
                <span class="room-info-label">Harga Per Malam</span>
                <span class="room-info-value">Rp. {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</span>
            </div>
            @if($kamar->fasilitas && is_array($kamar->fasilitas))
                <div class="room-info-row">
                    <span class="room-info-label">Fasilitas</span>
                    <span class="room-info-value">{{ implode(', ', $kamar->fasilitas) }}</span>
                </div>
            @endif
        </div>

        <!-- Form Reservasi -->
        <form action="{{ route('reservasi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">

            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color: #e74c3c;">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                    id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required value="{{ old('nama') }}">
                @error('nama')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color: #e74c3c;">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                    id="email" name="email" placeholder="Masukkan email Anda" required value="{{ old('email') }}">
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon <span style="color: #e74c3c;">*</span></label>
                <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                    id="telepon" name="telepon" placeholder="Contoh: 08123456789" required value="{{ old('telepon') }}">
                @error('telepon')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="check_in">Check In <span style="color: #e74c3c;">*</span></label>
                    <input type="date" class="form-control @error('check_in') is-invalid @enderror" 
                        id="check_in" name="check_in" required value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}">
                    @error('check_in')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="check_out">Check Out <span style="color: #e74c3c;">*</span></label>
                    <input type="date" class="form-control @error('check_out') is-invalid @enderror" 
                        id="check_out" name="check_out" required value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    @error('check_out')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan (Opsional)</label>
                <textarea class="form-control @error('catatan') is-invalid @enderror" 
                    id="catatan" name="catatan" rows="4" placeholder="Masukkan catatan atau permintaan khusus...">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="btn-group-reservasi">
                <a href="{{ route('kamar.list') }}" class="btn-reservasi btn-reservasi-cancel">Batal</a>
                <button type="submit" class="btn-reservasi btn-reservasi-submit">Pesan Sekarang</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
