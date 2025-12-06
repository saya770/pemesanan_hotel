<body>
    @include('admin.layouts.header')
    <div class="container-fluid" style="margin-top: 20px;">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0"><i class="fas fa-door-open"></i> Tambah Kamar Baru</h3>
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

                        <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="nomor_kamar"><strong>Nomor Kamar</strong></label>
                                <input type="text" class="form-control @error('nomor_kamar') is-invalid @enderror" 
                                    id="nomor_kamar" name="nomor_kamar" value="{{ old('nomor_kamar') }}" required>
                                @error('nomor_kamar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="tipe_kamar"><strong>Tipe Kamar</strong></label>
                                <select class="form-control @error('tipe_kamar') is-invalid @enderror" 
                                    id="tipe_kamar" name="tipe_kamar" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Single" {{ old('tipe_kamar') == 'Single' ? 'selected' : '' }}>Single</option>
                                    <option value="Double" {{ old('tipe_kamar') == 'Double' ? 'selected' : '' }}>Double</option>
                                    <option value="Suite" {{ old('tipe_kamar') == 'Suite' ? 'selected' : '' }}>Suite</option>
                                </select>
                                @error('tipe_kamar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fasilitas"><strong>Fasilitas</strong> (Centang semua yang tersedia)</label>
                                <div class="row">
                                    @foreach($facilities as $facility => $price)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input facility-checkbox @error('fasilitas') is-invalid @enderror" 
                                                    type="checkbox" 
                                                    name="fasilitas[]" 
                                                    id="fasilitas_{{ strtolower(str_replace(' ', '_', $facility)) }}" 
                                                    value="{{ $facility }}"
                                                    data-price="{{ $price }}"
                                                    {{ is_array(old('fasilitas')) && in_array($facility, old('fasilitas')) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="fasilitas_{{ strtolower(str_replace(' ', '_', $facility)) }}">
                                                    {{ $facility }} (Rp. {{ number_format($price, 0, ',', '.') }})
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                @error('fasilitas')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                @error('fasilitas.*')
                                    <span class="text-danger small d-block">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Centang semua fasilitas yang tersedia di kamar ini</small>
                            </div>
                            <div class="form-group">
                                <label for="image_path"><strong>Gambar Kamar</strong></label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('image_path') is-invalid @enderror" 
                                        id="image_path" name="image_path" accept="image/*">
                                    <label class="custom-file-label" for="image_path">Pilih file...</label>
                                </div>
                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Max: 2MB)</small>
                                @error('image_path')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="imagePreview" style="margin-top: 10px;"></div>
                            </div>

                            <div class="form-group">
                                <label for="status"><strong>Status</strong></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                    <option value="dipesan" {{ old('status') == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-top: 20px;, text-align: center;">
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-save"></i> Simpan Kamar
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

<script>
    // Data harga dari backend
    const roomTypes = @json($roomTypes);
    const facilities = @json($facilities);

    // Format currency
    function formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(value);
    }

    // Update harga
    function updatePrice() {
        const roomType = document.getElementById('tipe_kamar').value;
        const basePrice = roomTypes[roomType] || 0;
        
        // Hitung harga fasilitas
        let facilityPrice = 0;
        document.querySelectorAll('.facility-checkbox:checked').forEach(checkbox => {
            facilityPrice += parseInt(checkbox.dataset.price);
        });

        const totalPrice = basePrice + facilityPrice;

        // Update display
        document.getElementById('basePriceDisplay').textContent = basePrice > 0 ? formatCurrency(basePrice) : 'Pilih tipe kamar terlebih dahulu';
        document.getElementById('facilityPriceDisplay').textContent = formatCurrency(facilityPrice);
        document.getElementById('totalPriceDisplay').textContent = formatCurrency(totalPrice);
    }

    // Event listeners
    document.getElementById('tipe_kamar').addEventListener('change', updatePrice);
    document.querySelectorAll('.facility-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updatePrice);
    });

    // Initial update on page load
    window.addEventListener('load', updatePrice);
</script>