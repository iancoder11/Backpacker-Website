<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>West Mountains | Adventure Awaits</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; overflow-x: hidden; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.3), rgba(5,5,5,1)), 
                        url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; background-position: center; height: 95vh;
        }

        /* Navbar Glassmorphism - Perbaikan: Harus fixed agar scroll effect terlihat */
        nav { transition: all 0.4s ease; border-bottom: 1px solid transparent; position: fixed; width: 100%; z-index: 50; }
        .nav-scrolled { background: rgba(5,5,5,0.8); backdrop-filter: blur(15px); padding-top: 1.2rem; padding-bottom: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <div id="searchOverlay" class="fixed inset-0 bg-[#050505]/95 z-[100] hidden flex flex-col justify-center items-center px-6 backdrop-blur-2xl transition-all duration-500">
    <button onclick="toggleSearch()" class="absolute top-10 right-12 text-white/30 text-4xl font-light hover:text-white hover:rotate-90 transition-all">&times;</button>
    <div class="w-full max-w-2xl text-center">
        <form action="search.php" method="GET">
            <input type="text" name="q" placeholder="What are you looking for?" 
                   class="w-full bg-transparent border-b border-white/10 py-6 text-3xl font-serif-premium text-center focus:outline-none focus:border-white/40 transition-all text-white placeholder:text-white/10"
                   required>
            <p class="mt-4 text-[9px] tracking-[0.4em] uppercase text-gray-500">Press Enter to Search</p>
        </form>
    </div>
</div>

    <nav id="navbar" class="flex justify-between items-center px-12 py-10 uppercase text-[9px] tracking-[0.4em] font-medium">
        <div class="flex gap-10 flex-1">
            <a href="#about" class="hover:text-blue-400 transition-colors opacity-80">About Us</a>
            <a href="explore.php" class="hover:text-blue-400 transition-colors opacity-80">Explore</a>
        </div>
        
        <a href="index.php" class="text-3xl font-serif-premium tracking-tighter flex-none">W</a>
        
        <div class="flex gap-10 items-center justify-end flex-1">
            <a href="journal.php" class="hover:text-blue-400 transition-colors opacity-80">Journal</a>
            <button onclick="toggleSearch()" class="opacity-60 hover:opacity-100 transition-all group p-1">
                <svg class="group-hover:scale-110 transition-transform" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
        </div>
    </nav>

    <header class="hero-section flex flex-col justify-center items-center text-center">
        <h1 class="text-6xl md:text-8xl font-serif-premium mb-6 tracking-tight">The West Mountains</h1>
        <p class="italic text-lg opacity-40 font-light tracking-widest">It's better with Mountains</p>
    </header>

    <section id="about" class="max-w-6xl mx-auto py-32 px-6 text-center">
        <h2 class="text-4xl font-serif-premium mb-8">Our Mission</h2>
        <p class="max-w-3xl mx-auto text-gray-500 leading-loose font-light italic">
            "We seek to provide the most authentic content from adventures and travellers around the world. Our mission is to inspire people to experience the wilderness."
        </p>
    </section>

    <footer class="py-16 border-t border-white/5 text-center">
        <p class="text-[9px] tracking-[0.3em] uppercase text-gray-600">&copy; 2026 West Mountains</p>
    </footer>

    <script>
        // Memastikan elemen ada sebelum menambahkan event listener
        const nav = document.getElementById('navbar');
        const searchOverlay = document.getElementById('searchOverlay');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });

        function toggleSearch() {
            searchOverlay.classList.toggle('hidden');
            if (!searchOverlay.classList.contains('hidden')) {
                searchOverlay.querySelector('input').focus();
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape" && !searchOverlay.classList.contains('hidden')) {
                toggleSearch();
            }
        });
        
    </script>
</body>
</html>