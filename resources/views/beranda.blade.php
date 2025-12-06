<body>
    @include('layouts.header')
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="color: white; text-align: center; font-size: 3rem; margin-bottom: 10px;, font-family: 'Poppins', sans-serif; font-weight: 600; letter-spacing: 5px;">
            FASILITAS YANG TERSEDIA DI HOTEL BREEZO
        </h1>
        <p style="color: #e8e8e8; text-align: center; font-size: 1.4rem; line-height: 1.6; max-width: 800px; margin: 0 auto; font-family: 'Segoe UI', sans-serif;">
                Nikmati pengalaman menginap yang tak terlupakan dengan layanan dan fasilitas terbaik kami.
            </p>
    </div>
    <div class="container" style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; align-items: center; gap: 40px; margin-bottom: 60px; background: white; padding: 40px; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);">
            <div style="flex-shrink: 0;">
                <img src="/gambar/1.jpg" alt="Hotel Interior" 
                     style="width: 600px; height: 400px; object-fit: cover; display: block;">
            </div>
            <div style="flex: 1;">
                <p style="color: #333; font-size: 1.1rem; line-height: 1.7; font-family: 'Segoe UI', sans-serif; margin: 0;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                    Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
                    Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                </p>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 40px; margin-bottom: 60px; background: white; padding: 40px; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; flex-shrink: 0;">
                <img src="/gambar/2.jpg" alt="Hotel Room 1" 
                     style="width: 280px; height: 380px; object-fit: cover; display: block;">
                <img src="/gambar/3.jpg" alt="Hotel Room 2" 
                     style="width: 280px; height: 380px; object-fit: cover; display: block;">
            </div>
            <div style="flex: 1;">
                <p style="color: #333; font-size: 1.1rem; line-height: 1.7; font-family: 'Segoe UI', sans-serif; margin: 0;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                    Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
                    Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                </p>
            </div>
        </div>
        <div style="margin-bottom: 60px;">
            <img src="/gambar/4.JPG" alt="Hotel View" 
                 style="width: 100%; height: 600px; object-fit: cover; display: block;">
        </div>
        <div style="display: flex; gap: 20px; margin-bottom: 60px;">
            <img src="/gambar/5.JPG" alt="Hotel Facility 1" 
                 style="width: 50%; height: 500px; object-fit: cover; display: block;">
            <img src="/gambar/7.JPG" alt="Hotel Facility 2" 
                 style="width: 50%; height: 500px; object-fit: cover; display: block;">
        </div>
    </div>
    <style>
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
 
        @media (max-width: 1200px) {
            div[style*="display: flex"] {
                flex-direction: column;
                gap: 30px !important;
            }
            
            img[style*="width: 600px"] {
                width: 100% !important;
                max-width: 600px !important;
                margin: 0 auto;
            }
            
            div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            img[style*="width: 280px"] {
                width: 100% !important;
                max-width: 400px !important;
                height: 300px !important;
                margin: 0 auto;
            }
            
            img[style*="width: 50%"] {
                width: 100% !important;
                height: 400px !important;
            }
            
            .container {
                padding: 0 15px;
            }
        }

        @media (max-width: 768px) {
            div[style*="background: linear-gradient"] h1 {
                font-size: 2.2rem !important;
            }
            
            div[style*="background: linear-gradient"] p {
                font-size: 1.2rem !important;
            }
            
            div[style*="padding: 40px"] {
                padding: 30px 20px !important;
            }
            
            img[style*="height: 600px"] {
                height: 400px !important;
            }
            
            img[style*="height: 500px"] {
                height: 350px !important;
            }
        }

        @media (max-width: 576px) {
            div[style*="background: linear-gradient"] h1 {
                font-size: 1.8rem !important;
            }
            
            div[style*="background: linear-gradient"] p {
                font-size: 1.1rem !important;
            }
            
            div[style*="padding: 40px"] {
                padding: 20px 15px !important;
            }
            
            img[style*="height: 600px"] {
                height: 300px !important;
            }
            
            img[style*="height: 500px"] {
                height: 250px !important;
            }
            
            p[style*="font-size: 1.1rem"] {
                font-size: 1rem !important;
                line-height: 1.6 !important;
            }
        }
    </style>
</body>