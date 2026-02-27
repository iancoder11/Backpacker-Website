<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Journal | West Mountains</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; overflow-x: hidden; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
        .journal-hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(5,5,5,1)), 
                        url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=1920');
            background-size: cover; background-position: center; height: 75vh;
        }
        nav { transition: all 0.4s ease; position: fixed; width: 100%; z-index: 50; }
        .nav-scrolled { 
            background: rgba(5,5,5,0.8); backdrop-filter: blur(15px); 
            padding-top: 1.2rem; padding-bottom: 1.2rem; 
            border-bottom: 1px solid rgba(255,255,255,0.05); 
        }
    </style>
</head>
<body>

    <div id="searchOverlay" class="fixed inset-0 bg-[#050505]/95 z-[100] hidden flex flex-col justify-center items-center px-6 backdrop-blur-2xl transition-all duration-500">
        <button onclick="toggleSearch()" class="absolute top-10 right-12 text-white/30 text-4xl font-light hover:text-white hover:rotate-90 transition-all">&times;</button>
        <div class="w-full max-w-2xl text-center">
            <form action="search_results.php" method="GET">
                <input type="text" name="q" placeholder="Type to search..." 
                       class="w-full bg-transparent border-b border-white/10 py-6 text-3xl font-serif-premium text-center focus:outline-none focus:border-white/40 transition-all text-white placeholder:text-white/10">
            </form>
        </div>
    </div>

    <nav id="navbar" class="flex justify-between items-center px-12 py-10 uppercase text-[9px] tracking-[0.4em] font-medium">
        <div class="flex gap-10 flex-1">
            <a href="index.php" class="hover:text-blue-400 transition-colors opacity-80 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Back</span>
            </a>
        </div>
        <a href="index.php" class="text-3xl font-serif-premium tracking-tighter flex-none hover:scale-105 transition-transform">W</a>
        <div class="flex gap-10 items-center justify-end flex-1">
            <a href="explore.php" class="hover:text-blue-400 transition-colors opacity-80">Explore</a>
            <button onclick="toggleSearch()" class="opacity-60 hover:opacity-100 transition">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
        </div>
    </nav>

    <header class="journal-hero flex flex-col justify-center items-center text-center px-6">
        <span class="text-[10px] tracking-[0.6em] uppercase text-blue-500 mb-4 font-bold">The Compass Journal</span>
        <h1 class="text-6xl md:text-7xl font-serif-premium mb-6 tracking-tight">Our Stories</h1>
        <p class="italic text-gray-400 text-lg opacity-60 font-light tracking-widest">Tales from the edge of the world</p>
    </header>

    <main class="max-w-5xl mx-auto py-24 px-10 pb-32">
        <div class="space-y-32">
            <?php 
            // PASTIKAN TABLE NAME BENAR (journal, bukan destinations)
            $sql = "SELECT * FROM journal ORDER BY id ASC";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)): 
            ?>
                <article class="text-center group">
                    <a href="post.php?id=<?= $row['id'] ?>" class="block overflow-hidden mb-12 rounded-sm aspect-video shadow-2xl bg-zinc-900">
                        <img src="<?= $row['image_url'] ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-1000 group-hover:scale-105">
                    </a>
                    
                    <div class="max-w-2xl mx-auto">
                        <span class="text-[9px] text-blue-500 font-bold tracking-[0.4em] uppercase mb-4 block underline underline-offset-8 decoration-white/10 italic">
                            <?= date('M d, Y', strtotime($row['date_posted'])) ?>
                        </span>
                        
                        <a href="post.php?id=<?= $row['id'] ?>">
                            <h2 class="text-4xl font-serif-premium mb-6 group-hover:text-blue-400 transition-colors duration-500"><?= $row['title'] ?></h2>
                        </a>
                        
                        <p class="text-gray-400 leading-loose font-light mb-8 italic opacity-80">
                            "<?= substr(strip_tags($row['content']), 0, 160) ?>..."
                        </p>
                        <span class="text-[10px] text-gray-600 tracking-[0.2em] uppercase font-semibold">— Written by <?= $row['author'] ?></span>
                    </div>
                </article>
            <?php 
                endwhile; 
            else: 
            ?>
                <div class="text-center py-20">
                    <p class="text-gray-600 tracking-widest uppercase text-[10px]">No journal entries found.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="py-16 border-t border-white/5 text-center text-[9px] tracking-[0.3em] uppercase text-gray-700">
        &copy; 2026 West Mountains Journal - It's better with Mountains
    </footer>

    <script>
        const nav = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) nav.classList.add('nav-scrolled');
            else nav.classList.remove('nav-scrolled');
        });

        function toggleSearch() {
            const overlay = document.getElementById('searchOverlay');
            overlay.classList.toggle('hidden');
            if (!overlay.classList.contains('hidden')) overlay.querySelector('input').focus();
        }
    </script>
</body>
</html>