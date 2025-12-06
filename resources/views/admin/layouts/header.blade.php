<body>
    <header class="breezo-header">
        <div class="logo-left">BREEZO</div>
        <nav class="nav-center">
            <ul class="nav-menu">
                <li class="{{ request()->routeIs('index') ? 'active' : '' }}">
                    <a href="{{ url('/admin/index') }}">Beranda</a>
                </li>
                <li class="{{ request()->routeIs('admin.kamar.index') || request()->routeIs('admin.kamar.*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/kamar') }}">Kamar</a>
                </li>
                <li class="{{ request()->routeIs('reservasi') ? 'active' : '' }}">
                    <a href="{{ url('/admin/reservasi') }}">Reservasi</a>
                </li>
            </ul>
        </nav>
        
        <!-- Tombol Logout di kanan -->
        <div class="logout-btn-wrapper">
            <a href="{{ url('/admin/logout') }}" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="logout-form" action="{{ url('/admin/logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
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
    
    /* Tombol Logout */
    .logout-btn-wrapper {
        position: relative;
        min-width: 120px;
        text-align: right;
    }
    
    .logout-btn {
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
    }
</style>
</body>