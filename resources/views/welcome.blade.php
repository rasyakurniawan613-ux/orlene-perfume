<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orlène - Authentic Signature</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .font-serif { font-family: 'Playfair Display', serif; }
        
        .video-docker video {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            object-fit: cover;
        }

        .scroll-reveal {
            transition: all 1.2s cubic-bezier(0.2, 0, 0.2, 1);
            opacity: 0;
            transform: translateY(40px);
        }

        .reveal-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .bg-gold-soft { background-color: #f4f1ea; }

        /* Style untuk Navbar saat di-scroll */
        .nav-scrolled {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
            color: #1c1917 !important; /* stone-900 */
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 leading-relaxed">

    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 py-8 px-6 md:px-20 flex justify-between items-center text-white">
        <div class="text-2xl font-serif tracking-widest uppercase">Orlène</div>
        
        <ul class="hidden md:flex space-x-10 text-[10px] uppercase tracking-[0.3em] font-light">
            <li><a href="#home" class="hover:opacity-50 transition">Home</a></li>
            <li><a href="#philosophy" class="hover:opacity-50 transition">Philosophy</a></li>
            <li><a href="#about-owner" class="hover:opacity-50 transition">Owner</a></li>
            <li><a href="#marketplace" class="hover:opacity-50 transition">Collection</a></li>
        </ul>

        <div class="md:hidden italic font-serif text-sm">Menu</div>
    </nav>

    <section id="home" class="relative h-screen flex flex-col items-center justify-center text-center text-white px-6 overflow-hidden">
        <div class="video-docker absolute top-0 left-0 w-full h-full overflow-hidden">
            <video class="absolute" autoplay muted loop playsinline>
                <source src="{{ asset('images/bg-orlene.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>
        </div>

        <div class="relative z-10 border border-white/30 p-10 backdrop-blur-sm">
            <h2 class="text-sm uppercase tracking-[0.5em] mb-4 font-light">The Masterpiece of</h2>
            <h1 class="text-7xl md:text-9xl font-serif mb-6">Orlène</h1>
            <div class="h-[1px] w-20 bg-white mx-auto mb-8"></div>
            
            <a href="#marketplace" class="group relative inline-block px-8 py-4 font-light tracking-widest uppercase text-sm border border-white hover:text-black transition duration-500">
                <span class="relative z-10">Cek Perfume</span>
                <div class="absolute inset-0 bg-white scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500"></div>
            </a>
        </div>
        
        <div class="absolute bottom-10 animate-bounce z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <section id="philosophy" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="scroll-reveal">
                    <h3 class="font-serif text-2xl mb-4 italic">Pure Essence</h3>
                    <p class="text-stone-500 font-light text-sm tracking-wide">Menggunakan bahan baku grade tertinggi yang diimpor langsung dari Grasse, Prancis.</p>
                </div>
                <div class="scroll-reveal">
                    <h3 class="font-serif text-2xl mb-4 italic">Long Lasting</h3>
                    <p class="text-stone-500 font-light text-sm tracking-wide">Konsentrasi Extrait de Parfum yang menjamin ketahanan aroma hingga 12 jam lebih.</p>
                </div>
                <div class="scroll-reveal">
                    <h3 class="font-serif text-2xl mb-4 italic">Artisanal Craft</h3>
                    <p class="text-stone-500 font-light text-sm tracking-wide">Setiap racikan dibuat secara manual dan terbatas untuk menjaga eksklusivitas.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about-owner" class="py-24 px-6 md:px-20 max-w-6xl mx-auto scroll-reveal">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <img src="{{ asset('images/owner-orlene.jpg') }}" alt="Owner Orlène" class="w-full h-[600px] object-cover shadow-2xl grayscale hover:grayscale-0 transition duration-700">
                <div class="absolute -bottom-6 -right-6 w-48 h-48 border-4 border-stone-300 -z-10"></div>
            </div>
            
            <div>
                <h3 class="text-stone-400 uppercase tracking-widest text-sm mb-2">Meet the Creator</h3>
                <h2 class="text-5xl font-serif mb-8 text-stone-800 italic leading-tight">"Wewangian adalah jejak memori yang tertinggal."</h2>
                <p class="text-stone-600 mb-6 text-lg font-light leading-relaxed">
                    Orlène lahir dari visi saya untuk menghadirkan kemewahan yang personal. Setiap botol bukan sekadar cairan, melainkan cerita, emosi, dan karakter yang saya kurasi dengan teliti.
                </p>
                <p class="text-stone-600 mb-10 text-lg font-light leading-relaxed">
                    Sebagai owner, saya memastikan setiap bahan yang digunakan memiliki kualitas terbaik untuk menemani langkah Anda menciptakan sejarah baru.
                </p>
                
                <a href="#marketplace" class="inline-block text-stone-800 font-semibold border-b-2 border-stone-800 pb-2 hover:text-stone-500 hover:border-stone-500 transition-all uppercase tracking-widest text-xs">
                    Jelajahi Koleksi &rarr;
                </a>
            </div>
        </div>
    </section>

    <section id="marketplace" class="py-24 bg-gold-soft scroll-reveal">
        <div class="text-center mb-16">
            <h3 class="text-stone-400 uppercase tracking-widest text-xs mb-2">The Collection</h3>
            <h2 class="text-5xl font-serif italic text-stone-800">Signature Scents</h2>
            <div class="w-16 h-[1px] bg-stone-400 mx-auto mt-6"></div>
        </div>
        
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                
                <div class="text-center group cursor-pointer scroll-reveal">
                    <div class="bg-white p-6 mb-6 overflow-hidden shadow-sm border border-stone-100 font-serif">
                        <img src="{{ asset('images/rose-mirage.jpg') }}" alt="Rose Mirage" class="w-full h-96 object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <h4 class="font-serif text-2xl mb-2 italic">Rose Mirage</h4>
                    <p class="text-stone-400 text-[10px] mb-4 uppercase tracking-[0.2em]">Damask Rose • Saffron • Vanilla</p>
                    <p class="font-light text-stone-800 tracking-widest text-sm italic">IDR 549.000</p>
                </div>

                <div class="text-center group cursor-pointer scroll-reveal">
                    <div class="bg-white p-6 mb-6 overflow-hidden shadow-sm border border-stone-100">
                        <img src="{{ asset('images/golden-sand.jpg') }}" alt="Golden Sand" class="w-full h-96 object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <h4 class="font-serif text-2xl mb-2 italic">Golden Sand</h4>
                    <p class="text-stone-400 text-[10px] mb-4 uppercase tracking-[0.2em]">Amber • Bergamot • Musk</p>
                    <p class="font-light text-stone-800 tracking-widest text-sm italic">IDR 499.000</p>
                </div>

                <div class="text-center group cursor-pointer scroll-reveal">
                    <div class="bg-white p-6 mb-6 overflow-hidden shadow-sm border border-stone-100">
                        <img src="{{ asset('images/midnight-velvet.jpg') }}" alt="Midnight Velvet" class="w-full h-96 object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <h4 class="font-serif text-2xl mb-2 italic">Midnight Velvet</h4>
                    <p class="text-stone-400 text-[10px] mb-4 uppercase tracking-[0.2em]">Oud • Lavender • Patchouli</p>
                    <p class="font-light text-stone-800 tracking-widest text-sm italic">IDR 589.000</p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-stone-900 text-white">
        <div class="container mx-auto px-6 text-center scroll-reveal">
            <p class="text-4xl font-serif italic mb-8 max-w-3xl mx-auto">"Aromanya sangat mewah dan berkarakter. Orlène benar-benar memberikan standar baru bagi parfum lokal."</p>
            <div class="h-[1px] w-12 bg-gold-soft mx-auto mb-4"></div>
            <p class="uppercase tracking-widest text-xs font-light">— Rasya. (Owner)</p>
        </div>
    </section>

    <footer class="bg-white pt-20 pb-10 border-t border-stone-200">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <h2 class="font-serif text-3xl mb-6">Orlène</h2>
                <p class="text-stone-500 text-sm leading-relaxed">Definisi kemewahan dalam setiap semprotan. Kami menghadirkan aroma yang tak terlupakan bagi mereka yang menghargai kualitas.</p>
            </div>
            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-widest mb-6">Explore</h4>
                <ul class="text-stone-500 text-sm space-y-4">
                    <li><a href="#home" class="hover:text-stone-800 transition">Shop All</a></li>
                    <li><a href="#marketplace" class="hover:text-stone-800 transition">New Arrivals</a></li>
                    <li><a href="#marketplace" class="hover:text-stone-800 transition">Best Sellers</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-widest mb-6">Support</h4>
                <ul class="text-stone-500 text-sm space-y-4">
                    <li><a href="#" class="hover:text-stone-800 transition">Contact Us : 0857725051737</a></li>
                    <li><a href="#" class="hover:text-stone-800 transition">Shipping Policy</a></li>
                    <li><a href="#" class="hover:text-stone-800 transition">Terms of Service</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-widest mb-6">Follow Us</h4>
                <ul class="text-stone-500 text-sm space-y-4">
                    <li><a href="#" class="hover:text-stone-800 transition">Instagram : @Orleneofficial</a></li>
                    <li><a href="#" class="hover:text-stone-800 transition">TikTok : @Orleneofficial</a></li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-stone-100 pt-8 text-center text-stone-400 text-xs tracking-widest uppercase">
            &copy; 2026 Orlène Perfume. Crafted by [Rasya].
        </div>
    </div>
</footer>

    <script>
        // Efek Navbar saat scroll
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
        });

        // Intersection Observer untuk animasi muncul (reveal)
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
    </script>

</body>
</html>