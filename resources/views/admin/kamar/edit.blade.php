<body>
    @include('admin.layouts.header')
    <div class="container-fluid" style="margin-top: 20px;">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0"><i class="fas fa-door-open"></i> Edit Kamar - {{ $kamar->nomor_kamar }}</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Terjadi Kesalahan!</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="nomor_kamar"><strong>Nomor Kamar</strong></label>
                                <input type="text" class="form-control @error('nomor_kamar') is-invalid @enderror" 
                                    id="nomor_kamar" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
                                @error('nomor_kamar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tipe_kamar"><strong>Tipe Kamar</strong></label>
                                <select class="form-control @error('tipe_kamar') is-invalid @enderror" 
                                    id="tipe_kamar" name="tipe_kamar" required>
                                    <option value="Single" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Single' ? 'selected' : '' }}>Single</option>
                                    <option value="Double" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Double' ? 'selected' : '' }}>Double</option>
                                    <option value="Suite" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Suite' ? 'selected' : '' }}>Suite</option>
                                </select>
                                @error('tipe_kamar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fasilitas"><strong>Fasilitas</strong></label>
                                
                                @php
                                    $fasilitasOptions = $facilities ?? ['AC', 'TV', 'Mesin Kopi', 'PS 5'];
                                    
                                    // Jika sedang edit, ambil data dari database
                                    $selectedFasilitas = isset($kamar) ? 
                                        (is_array($kamar->fasilitas) ? $kamar->fasilitas : []) : 
                                        (old('fasilitas', []));
                                        
                                    if (!is_array($selectedFasilitas)) {
                                        $selectedFasilitas = [];
                                    }
                                @endphp
                                
                                <div class="row">
                                    @foreach($fasilitasOptions as $fasilitas => $harga)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input @error('fasilitas') is-invalid @enderror" 
                                                    type="checkbox" 
                                                    name="fasilitas[]" 
                                                    id="fasilitas_{{ strtolower(str_replace(' ', '_', $fasilitas)) }}" 
                                                    value="{{ $fasilitas }}"
                                                    {{ in_array($fasilitas, $selectedFasilitas) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="fasilitas_{{ strtolower(str_replace(' ', '_', $fasilitas)) }}">
                                                    {{ $fasilitas }} (Rp. {{ number_format($harga, 0, ',', '.') }})
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                @error('fasilitas')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="image_path"><strong>Gambar Kamar</strong></label>
                                
                                @if($kamar->image_path)
                                    <div class="mb-3">
                                        <p><strong>Gambar Saat Ini:</strong></p>
                                        <img src="{{ asset('storage/' . $kamar->image_path) }}" alt="{{ $kamar->nomor_kamar }}" 
                                            style="max-width: 200px; max-height: 200px; border: 1px solid #ccc; padding: 5px; border-radius: 4px;">
                                    </div>
                                @endif

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('image_path') is-invalid @enderror" 
                                        id="image_path" name="image_path" accept="image/*">
                                    <label class="custom-file-label" for="image_path">
                                        {{ $kamar->image_path ? 'Pilih gambar baru...' : 'Pilih file...' }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Max: 2MB). Biarkan kosong jika tidak ingin mengubah gambar.</small>
                                @error('image_path')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="imagePreview" style="margin-top: 10px;"></div>
                            </div>

                            <div class="form-group">
                                <label for="status"><strong>Status</strong></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                    <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="terisi" {{ old('status', $kamar->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                    <option value="dipesan" {{ old('status', $kamar->status) == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<style>
    /* ===== VARIABLES ===== */
    :root {
        --primary-color: #2c3e50;
        --success-color: #27ae60;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
        --light-bg: #f8f9fa;
        --border-color: #e0e0e0;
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
        color: var(--light-bg);
    }

    /* ===== CONTAINER SIZE ===== */
    .container-fluid {
        max-width: 1000px; /* Lebih kecil dari sebelumnya */
        margin: 0 auto;
        padding: 0 15px;
    }

    /* ===== CARD STYLES ===== */
    .card {
        border: none;
        border-radius: 6px;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
        background-color: white;
        margin-top: 10px;
    }

    .card-header {
        background-color: var(--primary-color) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 6px 6px 0 0 !important;
        padding: 12px 20px;
    }

    .card-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
    }

    .card-body {
        padding: 20px;
    }

    /* ===== FORM STYLES ===== */
    .form-group {
        margin-bottom: 16px;
    }

    label {
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 6px;
        display: block;
        font-size: 0.95rem;
    }

    .form-control {
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 0.9rem;
        background-color: white;
        height: auto;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 1px rgba(44, 62, 80, 0.2);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: var(--danger-color);
    }

    /* ===== CHECKBOX STYLES ===== */
    .form-check {
        margin-bottom: 8px;
        padding-left: 0;
    }

    .form-check-input {
        margin-top: 0.25rem;
        margin-right: 8px;
        width: 16px;
        height: 16px;
    }

    .form-check-label {
        font-weight: normal;
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    /* ===== FILE UPLOAD ===== */
    .custom-file {
        height: auto;
    }

    .custom-file-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 8px 12px;
        background-color: white;
        font-size: 0.9rem;
        height: auto;
    }

    .custom-file-input:focus ~ .custom-file-label {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 1px rgba(44, 62, 80, 0.2);
    }

    /* ===== BUTTON STYLES ===== */
    .btn {
        border-radius: 4px;
        font-weight: 600;
        padding: 8px 16px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    .btn-success {
        background-color: var(--success-color);
        color: white;
    }

    .btn-success:hover {
        background-color: #229954;
        color: white;
    }


    /* ===== ALERT STYLES ===== */
    .alert {
        border-radius: 4px;
        border: none;
        margin-bottom: 16px;
        padding: 12px 16px;
        font-size: 0.9rem;
    }

    .alert-danger {
        background-color: #fdeded;
        color: var(--danger-color);
        border-left: 4px solid var(--danger-color);
    }

    .alert ul {
        padding-left: 18px;
        margin-top: 8px;
        margin-bottom: 0;
    }

    .alert li {
        margin-bottom: 3px;
        font-size: 0.9rem;
    }

    /* ===== TEXT STYLES ===== */
    .invalid-feedback {
        color: var(--danger-color);
        font-size: 0.85rem;
        margin-top: 4px;
        display: block;
    }

    .text-danger {
        color: var(--danger-color) !important;
        font-size: 0.85rem;
    }

    .text-muted {
        color: var(--text-muted) !important;
        font-size: 0.8rem;
    }

    /* ===== ROW SPACING ===== */
    .row {
        margin-right: -8px;
        margin-left: -8px;
    }

    .col-md-6 {
        padding-right: 8px;
        padding-left: 8px;
    }

    .mb-2 {
        margin-bottom: 8px !important;
    }

    .mt-2 {
        margin-top: 8px !important;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 0 12px;
        }
        
        .col-md-8.offset-md-2 {
            margin-left: 0;
            width: 100%;
        }
        
        .card-body {
            padding: 16px;
        }
        
        .card-header h3 {
            font-size: 1rem;
        }
        
        .btn {
            padding: 7px 14px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .card-body {
            padding: 12px;
        }
        
        .form-group {
            margin-bottom: 12px;
        }
        
        .form-control {
            padding: 7px 10px;
            font-size: 0.85rem;
        }
        
        .btn {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .alert {
            padding: 10px 12px;
        }
        
        .card-header {
            padding: 10px 16px;
        }
    }
</style>