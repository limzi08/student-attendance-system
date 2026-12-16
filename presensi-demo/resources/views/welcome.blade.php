<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>FacePresence | Presensi Mahasiswa Canggih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        
        /* Custom Glowing & Mesh Background Effects */
        .mesh-bg {
            background-color: #030712;
            background-image: 
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(6, 182, 212, 0.1) 0px, transparent 50%);
        }

        .glow-card:hover {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4);
        }

        /* Smooth Hide/Show Custom for Dropdown */
        .dropdown-animate {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(10px);
            opacity: 0;
            pointer-events: none;
        }
        .dropdown-animate.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
    </style>
</head>
<body class="mesh-bg text-gray-100 antialiased min-h-screen selection:bg-blue-500/30 selection:text-blue-200">

    <div class="fixed top-0 w-full px-4 sm:px-6 lg:px-8 z-50 mt-4">
        <nav class="max-w-7xl mx-auto bg-gray-950/60 backdrop-blur-xl border border-white/10 rounded-full px-6 py-3 flex justify-between items-center shadow-2xl shadow-blue-950/20">
            <!-- LOGO AREA – GANTI DENGAN GAMBAR -->
            <div class="flex items-center space-x-3 group cursor-pointer">
                <img src="https://upload.wikimedia.org/wikipedia/id/b/bb/Universitas_Perwira_Purbalingga_logo.png" 
                     alt="Logo Universitas Perwira Purbalingga" 
                     class="h-9 w-auto object-contain drop-shadow-md">
                <span class="font-extrabold text-xl tracking-tight bg-gradient-to-r from-white via-gray-200 to-gray-400 bg-clip-text text-transparent">FacePresence</span>
            </div>

            <div class="hidden md:flex items-center space-x-1 text-sm font-medium text-gray-400">
                <a href="#home" class="px-4 py-2 hover:text-white rounded-full hover:bg-white/5 transition-all">Beranda</a>
                <a href="#features" class="px-4 py-2 hover:text-white rounded-full hover:bg-white/5 transition-all">Fitur</a>
                <a href="#tech" class="px-4 py-2 hover:text-white rounded-full hover:bg-white/5 transition-all">Teknologi</a>
                <a href="#cta" class="px-4 py-2 hover:text-white rounded-full hover:bg-white/5 transition-all">Demo</a>
            </div>

            <div class="relative inline-block" id="loginDropdown">
                <button id="loginBtn" class="bg-white text-gray-950 hover:bg-gray-200 px-5 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-white/10 transition-all flex items-center gap-2 active:scale-95">
                    Login <i class="fas fa-chevron-down text-xs transition-transform duration-300" id="arrowIcon"></i>
                </button>
                <div id="loginMenu" class="dropdown-animate absolute right-0 mt-3 w-52 bg-gray-900/90 backdrop-blur-xl border border-white/10 shadow-2xl rounded-2xl p-1.5 z-20">
                    <a href="{{ url('/admin/login') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition">
                        <div class="w-7 h-7 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400">
                            <i class="fas fa-user-shield text-xs"></i>
                        </div>
                        <span class="font-medium">Admin / Dosen</span>
                    </a>
                    <a href=" http://localhost:5173/" target="_blank" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition">
                        <div class="w-7 h-7 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400">
                            <i class="fas fa-graduation-cap text-xs"></i>
                        </div>
                        <span class="font-medium">Mahasiswa</span>
                    </a>
                    <a href="{{ url('/admin/register') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition">
                        <div class="w-7 h-7 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400">
                            <i class="fas fa-user-shield text-xs"></i>
                        </div>
                        <span class="font-medium">Registrasi</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <section id="home" class="pt-36 pb-24 px-6 relative overflow-hidden">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 z-10 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/30 rounded-full px-4 py-1.5 text-blue-400 text-xs font-semibold tracking-wider uppercase mb-6 backdrop-blur-md">
                    <i class="fas fa-microchip text-xs animate-pulse"></i> Powered by Limzi Engine v12
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.1] text-white">
                    Presensi Kuliah <br>
                    <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-500 bg-clip-text text-transparent">Universitas Perwira Purbalingga</span>
                </h1>
                <p class="text-gray-400 text-lg mt-6 max-w-xl mx-auto lg:mx-0 leading-relaxed font-light">
                    Gabungan gokil <strong class="text-white font-medium">Face Recognition AI</strong> dan <strong class="text-white font-medium">GPS Geolocation</strong>. Sekali selfie, kehadiran langsung tercatat aman anti-titip absen.
                </p>
                
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 mt-8">
                    <a href="https://limewire.com/d/2b3W7#ILXBeNjX20" target="_blank" rel="noopener noreferrer">
                        <button class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-500/20 transition-all transform active:scale-95 flex items-center gap-3">
                            <i class="fab fa-android text-lg"></i> Download App
                        </button>
                    </a>
                    <button class="bg-white/5 hover:bg-white/10 border border-white/10 text-white px-8 py-4 rounded-2xl font-bold transition-all flex items-center gap-3 group">
                        <i class="fas fa-play text-gray-400 group-hover:text-white transition"></i> Lihat Demo
                    </button>
                </div>

                <div class="flex items-center justify-center lg:justify-start gap-6 mt-12 text-sm font-medium text-gray-400 border-t border-white/5 pt-8">
                    <div class="flex items-center gap-2 bg-white/5 px-3 py-1.5 rounded-xl border border-white/5">
                        <i class="fas fa-shield-alt text-emerald-400"></i> Anti Spoofing AI
                    </div>
                    <div class="flex items-center gap-2 bg-white/5 px-3 py-1.5 rounded-xl border border-white/5">
                        <i class="fas fa-map-marker-alt text-cyan-400"></i> Geofencing Radius
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 relative flex justify-center">
                <div class="absolute inset-0 bg-indigo-500/20 rounded-full blur-[120px] transform scale-75 animate-pulse"></div>
                
                <div class="relative z-10 w-full max-w-[360px] group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-3xl blur opacity-30 group-hover:opacity-50 transition duration-1000"></div>
                    <div class="relative bg-gray-900 border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=600&auto=format&fit=crop" alt="Face Recognition Model" class="w-full h-[400px] object-cover opacity-80 mix-blend-luminosity hover:mix-blend-normal transition duration-500">
                        
                        <div class="absolute inset-0 border-[3px] border-dashed border-blue-500/50 m-6 rounded-2xl pointer-events-none animate-pulse"></div>
                        
                        <div class="absolute bottom-4 inset-x-4 bg-gray-950/80 backdrop-blur-md border border-white/10 rounded-2xl p-4 flex items-center gap-4">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center text-blue-400 border border-blue-500/30">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div>
                                <span class="font-bold text-sm block text-white tracking-wide">Liveness Check</span>
                                <p class="text-xs text-emerald-400 flex items-center gap-1 mt-0.5">
                                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full inline-block animate-ping"></span> GPS Geolocation Active
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section id="features" class="py-24 px-6 border-t border-white/5 relative">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-indigo-400 font-bold text-xs uppercase tracking-widest bg-indigo-500/10 border border-indigo-500/20 px-3 py-1 rounded-full">Superpowered by Limzi</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mt-4 tracking-tight">Fitur yang Mengubah Cara Presensi</h2>
                <p class="text-gray-400 max-w-xl mx-auto mt-3 font-light">Didesain super seamless untuk pengalaman presensi mahasiswa masa kini.</p>
            </div>

            <div class="grid md:grid-cols-12 gap-6">
                <div class="md:col-span-7 bg-white/[0.02] border border-white/5 p-8 rounded-3xl glow-card transition-all duration-300 relative overflow-hidden flex flex-col justify-between group min-h-[280px]">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-blue-500/10 blur-[50px] rounded-full pointer-events-none transition group-hover:bg-blue-500/20"></div>
                    <div>
                        <div class="w-12 h-12 bg-blue-500/10 border border-blue-500/20 rounded-2xl flex items-center justify-center text-blue-400 mb-6 text-xl">
                            <i class="fas fa-face-viewfinder"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white tracking-tight">Face Recognition AI</h3>
                        <p class="text-gray-400 mt-3 font-light text-sm leading-relaxed max-w-md">Verifikasi wajah dengan algoritma deep learning. Mampu mendeteksi liveness wajah untuk mencegah kecurangan foto/video.</p>
                    </div>
                    <span class="text-xs text-blue-400/60 font-mono tracking-widest mt-6">ALGORITHM COMPLIANT //</span>
                </div>

                <div class="md:col-span-5 bg-white/[0.02] border border-white/5 p-8 rounded-3xl glow-card transition-all duration-300 relative overflow-hidden flex flex-col justify-between group min-h-[280px]">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-purple-500/10 blur-[50px] rounded-full pointer-events-none transition group-hover:bg-purple-500/20"></div>
                    <div>
                        <div class="w-12 h-12 bg-purple-500/10 border border-purple-500/20 rounded-2xl flex items-center justify-center text-purple-400 mb-6 text-xl">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white tracking-tight">GPS Geofencing</h3>
                        <p class="text-gray-400 mt-3 font-light text-sm leading-relaxed">Kunci koordinat ruang kelas secara presisi. Mahasiswa hanya bisa absen jika benar-benar berada di dalam radius kelas yang ditentukan.</p>
                    </div>
                    <span class="text-xs text-purple-400/60 font-mono tracking-widest mt-6">LOCATION LOCKED //</span>
                </div>

                <!-- (Bagian fitur tambahan jika ada, bisa diaktifkan kembali) -->
                <!-- 
                <div class="md:col-span-12 bg-gradient-to-r from-gray-900/50 to-indigo-950/20 border border-white/5 p-8 rounded-3xl glow-card transition-all duration-300 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 group">
                    ...
                </div>
                -->
            </div>
        </div>
    </section>

    <section id="tech" class="py-24 px-6 border-t border-white/5 bg-gray-950/30">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6">
                <span class="text-cyan-400 font-bold text-xs uppercase tracking-widest">Modern Core Architect</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mt-4 tracking-tight">Stack Modern untuk Masa Depan Kampus</h2>
                
                <ul class="space-y-4 mt-8">
                    <li class="flex gap-4 items-start bg-white/[0.01] border border-white/5 p-4 rounded-2xl hover:bg-white/[0.03] transition">
                        <div class="mt-1 text-cyan-400"><i class="fas fa-circle-check"></i></div>
                        <div>
                            <strong class="text-white font-semibold">Liveness Detection</strong>
                            <p class="text-sm text-gray-400 font-light mt-0.5">Memastikan kecocokan biometrik wajah asli, menolak spoofing cetak kertas/layar HP.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start bg-white/[0.01] border border-white/5 p-4 rounded-2xl hover:bg-white/[0.03] transition">
                        <div class="mt-1 text-blue-400"><i class="fas fa-circle-check"></i></div>
                        <div>
                            <strong class="text-white font-semibold">Micro Geofencing High Precision</strong>
                            <p class="text-sm text-gray-400 font-light mt-0.5">Akurasi deteksi radius lokasi mahasiswa hingga ketepatan melokalisir 3 meter.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start bg-white/[0.01] border border-white/5 p-4 rounded-2xl hover:bg-white/[0.03] transition">
                        <div class="mt-1 text-purple-400"><i class="fas fa-circle-check"></i></div>
                        <div>
                            <strong class="text-white font-semibold">End-to-End Data Encryption</strong>
                            <p class="text-sm text-gray-400 font-light mt-0.5">Privasi data wajah mahasiswa dienkripsi ketat demi menjaga kerahasiaan identitas.</p>
                        </div>
                    </li>
                </ul>

                <div class="mt-10 flex flex-wrap gap-4">
                    <div class="bg-gray-900 border border-white/10 rounded-2xl px-5 py-3 shadow-xl flex items-center gap-3">
                        <i class="fab fa-laravel text-2xl text-red-500"></i>
                        <div><p class="text-xs text-gray-400">Backend System</p><p class="text-sm font-bold text-white">Laravel 12</p></div>
                    </div>
                    <div class="bg-gray-900 border border-white/10 rounded-2xl px-5 py-3 shadow-xl flex items-center gap-3">
                        <i class="fab fa-vuejs text-2xl text-emerald-500"></i>
                        <div><p class="text-xs text-gray-400">Frontend App</p><p class="text-sm font-bold text-white">Vue 3 Framework</p></div>
                    </div>
                    <div class="bg-gray-900 border border-white/10 rounded-2xl px-5 py-3 shadow-xl flex items-center gap-3">
                        <i class="fas fa-brain text-2xl text-orange-400"></i>
                        <div><p class="text-xs text-gray-400">AI Processing</p><p class="text-sm font-bold text-white">TensorFlow</p></div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 bg-gradient-to-b from-white/[0.02] to-transparent border border-white/5 p-8 rounded-3xl relative">
                <div class="absolute inset-0 bg-blue-500/5 blur-xl rounded-3xl"></div>
                <div class="relative flex flex-col gap-4">
                    <div class="flex items-center gap-4 bg-gray-900/60 border border-white/5 p-4 rounded-2xl hover:border-blue-500/30 transition shadow-lg">
                        <div class="w-10 h-10 bg-blue-500/10 text-blue-400 rounded-xl flex items-center justify-center font-bold">1</div>
                        <div><p class="font-bold text-white text-sm">Buka Aplikasi & Login</p><p class="text-xs text-gray-400 font-light mt-0.5">Pilih mata kuliah aktif hari ini.</p></div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900/60 border border-white/5 p-4 rounded-2xl hover:border-indigo-500/30 transition shadow-lg">
                        <div class="w-10 h-10 bg-indigo-500/10 text-indigo-400 rounded-xl flex items-center justify-center font-bold">2</div>
                        <div><p class="font-bold text-white text-sm">Validasi Geofence</p><p class="text-xs text-gray-400 font-light mt-0.5">Sistem memverifikasi posisi radius dari kelas dosen.</p></div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900/60 border border-white/5 p-4 rounded-2xl hover:border-purple-500/30 transition shadow-lg">
                        <div class="w-10 h-10 bg-purple-500/10 text-purple-400 rounded-xl flex items-center justify-center font-bold">3</div>
                        <div><p class="font-bold text-white text-sm">Selfie AI Scan</p><p class="text-xs text-gray-400 font-light mt-0.5">Deteksi wajah instan dengan Liveness Checking.</p></div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900/60 border border-white/5 p-4 rounded-2xl hover:border-emerald-500/30 transition shadow-lg">
                        <div class="w-10 h-10 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center font-bold"><i class="fas fa-check"></i></div>
                        <div><p class="font-bold text-white text-sm">Absensi Berhasil!</p><p class="text-xs text-emerald-400 font-medium mt-0.5">Status kehadiran tersinkron ke portal akademik.</p></div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section id="cta" class="py-24 px-6 relative overflow-hidden">
        <div class="max-w-5xl mx-auto bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 rounded-3xl p-12 text-center relative shadow-2xl shadow-indigo-500/10 group">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:24px_24px] rounded-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Siap Uji Coba di Kampus Kamu?</h2>
                <p class="text-blue-100 max-w-lg mx-auto mt-4 font-light text-base leading-relaxed">Tinggalkan metode absensi kertas yang jadul. Rasakan demo gratis deployment FacePresence selama 30 hari penuh.</p>
                <div class="flex justify-center gap-4 mt-8 flex-wrap">
                    <button class="bg-white text-gray-950 hover:bg-gray-100 px-8 py-4 rounded-2xl font-bold transition shadow-lg shadow-white/5 active:scale-95 flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i> Jadwalkan Demo
                    </button>
                    <button class="bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-4 rounded-2xl font-bold transition active:scale-95 flex items-center gap-2">
                        <i class="fab fa-whatsapp"></i> Hubungi Tim
                    </button>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-950 border-t border-white/5 text-gray-500 py-16 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-12 gap-10">
            
            <div class="col-span-2 md:col-span-4">
                <div class="flex items-center gap-3">
                    <img src="https://upload.wikimedia.org/wikipedia/id/b/bb/Universitas_Perwira_Purbalingga_logo.png" 
                         alt="Logo Universitas Perwira Purbalingga" 
                         class="h-7 w-auto object-contain">
                    <span class="font-bold text-white text-lg tracking-tight">FacePresence</span>
                </div>
                <p class="mt-4 text-sm font-light leading-relaxed max-w-xs">Solusi ekosistem presensi pintar berbasis Face Recognition AI + Micro Geofencing untuk digitalisasi kampus terintegrasi.</p>
            </div>
            
            <div class="col-span-1 md:col-span-2 md:col-start-7">
                <h4 class="text-white font-bold text-sm tracking-wide mb-4 uppercase text-xs">Fitur Core</h4>
                <ul class="space-y-2.5 text-sm font-light">
                    <li><a href="#" class="hover:text-white transition">Face Matcher</a></li>
                    <li><a href="#" class="hover:text-white transition">Anti-Spoofing</a></li>
                    <li><a href="#" class="hover:text-white transition">Geofencing Tracking</a></li>
                </ul>
            </div>
            
            <div class="col-span-1 md:col-span-2">
                <h4 class="text-white font-bold text-sm tracking-wide mb-4 uppercase text-xs">Korporasi</h4>
                <ul class="space-y-2.5 text-sm font-light">
                    <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition">Karir Intern</a></li>
                    <li><a href="#" class="hover:text-white transition">Privacy Rules</a></li>
                </ul>
            </div>
            
            <div class="col-span-2 md:col-span-3">
                <h4 class="text-white font-bold text-sm tracking-wide mb-4 uppercase text-xs">Social Hub</h4>
                <div class="flex gap-4 text-lg">
                    <a href="#" class="w-9 h-9 bg-white/5 border border-white/5 rounded-xl flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 bg-white/5 border border-white/5 rounded-xl flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-9 h-9 bg-white/5 border border-white/5 rounded-xl flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition"><i class="fab fa-github"></i></a>
                </div>
                <p class="mt-4 text-xs font-mono text-gray-400"><i class="fas fa-envelope mr-2 text-blue-400"></i> hello@facepresence.id</p>
            </div>

        </div>
        
        <div class="max-w-7xl mx-auto border-t border-white/5 mt-12 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs font-light">
            <p>&copy; 2026 FacePresence. Crafted with absolute code perfection alongside Limzi Engine.</p>
            <p class="text-gray-600 font-mono">BUILD // PRODUCTION.12.04</p>
        </div>
    </footer>

    <script>
        const loginBtn = document.getElementById('loginBtn');
        const loginMenu = document.getElementById('loginMenu');
        const arrowIcon = document.getElementById('arrowIcon');
        
        if (loginBtn && loginMenu) {
            // Toggle dropdown click
            loginBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                loginMenu.classList.toggle('show');
                arrowIcon.classList.toggle('rotate-180');
            });
            
            // Close dropdown if user clicks outside anywhere
            document.addEventListener('click', function(e) {
                const dropdown = document.getElementById('loginDropdown');
                if (!dropdown.contains(e.target)) {
                    loginMenu.classList.remove('show');
                    arrowIcon.classList.remove('rotate-180');
                }
            });
        }
        
        // Smooth scroll implementation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    window.scrollTo({
                        top: target.offsetTop - 90, // navbar height offset padding
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>