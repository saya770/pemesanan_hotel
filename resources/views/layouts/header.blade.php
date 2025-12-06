<body>
    <header class="breezo-header">
        <div class="logo-left">BREEZO</div>
        <nav class="nav-center">
            <ul class="nav-menu">
                <li class="{{ request()->routeIs('index') ? 'active' : '' }}">
                    <a href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="{{ request()->routeIs('admin.kamar.index') || request()->routeIs('admin.kamar.*') ? 'active' : '' }}">
                    <a href="{{ url('/kamar') }}">Kamar</a>
                </li>
                <li class="{{ request()->routeIs('reservasi') ? 'active' : '' }}">
                    <a href="{{ url('/fasilitas') }}">Fasilitas</a>
                </li>
            </ul>
        </nav>
        
        <div class="contact-btn-wrapper {{ request()->routeIs('kontak') ? 'active' : '' }}">
            <a href="{{ url('/kontak') }}" class="contact-btn">
                <i class="fas fa-phone-alt"></i> Kontak
            </a>
        </div>
    </header>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
        font-family: 'Poppins', sans-serif;
    }
    
    body {
        background: url('/gambar/6.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
        padding-top: 80px;
    }
    
    /* HEADER */
    .breezo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 40px;
        min-height: 80px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1000;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
    }
    
    .logo-left {
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 1px;
        min-width: 120px;
    }
    
    .nav-center {
        display: flex;
        justify-content: center;
        flex: 1;
    }
    
    .nav-menu {
        list-style: none;
        display: flex;
        gap: 40px;
        margin: 0;
        padding: 0;
    }
    
    .nav-menu a {
        color: #2c3e50;
        text-decoration: none;
        font-weight: 500;
        font-size: 1rem;
        padding: 8px 0;
        transition: color 0.3s ease;
        position: relative;
    }
    
    .nav-menu a:hover {
        color: #3498db;
    }
    
    .nav-menu li.active a {
        color: #3498db;
        font-weight: 600;
    }
    
    .nav-menu li.active a::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 100%;
        height: 3px;
        background: #3498db;
        border-radius: 2px;
    }
    
    /* Tombol Kontak di kanan */
    .contact-btn-wrapper {
        position: relative;
        min-width: 120px;
        text-align: right;
    }
    
    .contact-btn {
        background: #2c3e50;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Poppins', sans-serif;
        transition: background-color 0.3s ease;
    }
    
    .contact-btn:hover {
        background: #34495e;
        text-decoration: none;
        color: white;
    }

    .contact-btn-wrapper.active .contact-btn {
        background: #3498db;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .breezo-header {
            flex-wrap: wrap;
            padding: 15px 20px;
            gap: 15px;
            min-height: 70px;
        }
        
        .logo-left {
            width: 100%;
            text-align: center;
            font-size: 1.5rem;
            min-width: auto;
        }
        
        .nav-center {
            width: 100%;
            order: 2;
        }
        
        .nav-menu {
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            width: 100%;
        }
        
        .contact-btn-wrapper {
            width: 100%;
            text-align: center;
            min-width: auto;
        }
        
        body {
            padding-top: 120px;
        }
    }
    
    @media (max-width: 480px) {
        .breezo-header {
            padding: 12px 15px;
        }
        
        .nav-menu {
            gap: 15px;
        }
        
        .nav-menu a {
            font-size: 0.9rem;
        }
        
        .contact-btn {
            font-size: 0.85rem;
            padding: 8px 15px;
        }
    }
</style>
</body>