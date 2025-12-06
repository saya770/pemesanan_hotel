<body>
    <div style="color: white; text-align: center; padding: 40px; max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">HUBUNGI KAMI</h1>
    </div>
    <div class="container mt-5">
        <div class="contact-grid">
            <div class="contact-card">
                <div class="card-icon">📷</div>
                <h3 class="card-title">Instagram</h3>
                <p class="card-detail">@breezohotel_</p>
                <a href="https://www.instagram.com/muh_z_gani?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" 
                   target="_blank" class="btn-instagram">
                    Follow Instagram
                </a>
            </div>
            <div class="contact-card form-container">
                <div class="card form-custom">
                    <div class="card-body">
                        <form action="{{ route('kontak.kirim') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="nama" class="form-label">👤 Nama Lengkap</label>
                                <input type="text" class="form-control form-custom-input" id="nama" name="nama" required 
                                    placeholder="Masukkan nama lengkap Anda">
                            </div>
                            
                            <div class="mb-4">
                                <label for="email" class="form-label">📧 Email</label>
                                <input type="email" class="form-control form-custom-input" id="email" name="email" required 
                                    placeholder="contoh@email.com">
                            </div>
                            
                            <div class="mb-4">
                                <label for="no_hp" class="form-label">📱 Nomor WhatsApp</label>
                                <input type="string" class="form-control form-custom-input" id="no_hp" name="no_hp" required 
                                    placeholder="62 812-3456-7890">
                            </div>
                            
                            <div class="mb-4">
                                <label for="pesan" class="form-label">💭 Pesan</label>
                                <textarea class="form-control form-custom-input" id="pesan" name="pesan" rows="4" required 
                                        placeholder="Tulis pesan Anda di sini..."></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-whatsapp">
                                    📤 Kirim ke WhatsApp
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>  
            <div class="contact-card">
                <div class="card-icon">📧</div>
                <h3 class="card-title">Email</h3>
                <p class="card-detail">hotelbreezo@gmail.com</p>
                <a href="mailto:masgani883@gmail.com" class="btn-email">
                    Kirim Email
                </a>
            </div>
        </div>
    </div>
    <style>
        body {
            background: url('/gambar/6.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            padding-top: 80px;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .contact-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
            gap: 40px; 
            margin-bottom: 40px;
            align-items: start;
        }

        .contact-card {
            background: #2c3e50; 
            padding: 40px 30px; 
            border-radius: 0%; 
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            height: auto;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);;
            border-color: #2c3e50;
        }

        .form-container {
            padding: 0;
            background: transparent;
            box-shadow: none;
            min-height: auto;
            height: auto;
            border: none;
        }

        .form-container:hover {
            transform: none;
            box-shadow: none;
            border: none;
        }

        .form-custom {
            background: #2c3e50;
            border-radius: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin: 0;
            height: 100%;
        }

        .form-custom .card-body {
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
        }

        .card-icon {
            font-size: 3.5rem; 
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .card-title {
            color: #ffffff; 
            font-size: 1.5rem; 
            margin-bottom: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card-detail {
            color: #ffffff; 
            font-size: 1.1rem; 
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .btn-instagram {
            background: #E1306C; 
            color: white; 
            padding: 14px 30px; 
            border-radius: 0; 
            text-decoration: none; 
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-email {
            background: #EA4335; 
            color: white; 
            padding: 14px 30px; 
            border-radius: 0; 
            text-decoration: none; 
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-instagram:hover, .btn-email:hover {
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-instagram:hover {
            background: #C41A5D;
        }

        .btn-email:hover {
            background: #D32F2F;
        }

        .form-custom-input {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 0;
            padding: 14px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .form-custom-input:focus {
            background: white;
            outline: none;
        }

        .form-custom-input::placeholder {
            color: #888;
            opacity: 0.8;
        }

        .form-label {
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 10px;
            font-size: 1rem;
            display: block;
            text-align: left;
        }

        .btn-whatsapp {
            background: #25D366;
            border: none;
            border-radius: 0;
            color: white;
            font-weight: 600;
            padding: 14px 40px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-top: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            cursor: pointer;
        }

        .btn-whatsapp:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(37, 211, 102, 0.3);
            background: #128C7E;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .contact-card {
                padding: 30px 20px;
                min-height: 350px;
            }
            
            .form-custom .card-body {
                padding: 30px 20px;
            }
            
            .btn-whatsapp {
                width: 100%;
                padding: 16px;
            }
            
            .page-title {
                font-size: 2rem;
                margin-bottom: 40px;
            }
        }

        @media (max-width: 576px) {
            .form-custom .card-body {
                padding: 25px 15px;
            }
            
            .form-custom-input {
                padding: 12px 15px;
            }
            
            .card-icon {
                font-size: 3rem;
            }
            
            .card-title {
                font-size: 1.3rem;
            }
            
            .contact-card {
                min-height: 320px;
            }
            
            .btn-instagram, .btn-email {
                width: 100%;
                padding: 16px;
            }
        }
    </style>
</body>