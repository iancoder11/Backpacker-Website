<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Destinations | West Mountains</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
        
        .explore-hero {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(5,5,5,1)), 
                        url('https://images.unsplash.com/photo-1454496522488-7a8e488e8606?q=80&w=1920');
            background-size: cover; background-position: center; height: 60vh;
        }

        nav { transition: all 0.4s ease; position: fixed; width: 100%; z-index: 50; }
        .nav-scrolled { background: rgba(5,5,5,0.8); backdrop-filter: blur(15px); padding-top: 1.2rem; padding-bottom: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <nav id="navbar" class="flex justify-between items-center px-12 py-10 uppercase text-[9px] tracking-[0.4em] font-medium">
        <div class="flex gap-10 flex-1">
            <a href="index.php" class="hover:text-blue-400 transition-colors opacity-80 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Back</span>
            </a>
        </div>
        <a href="index.php" class="text-3xl font-serif-premium tracking-tighter flex-none">W</a>
        <div class="flex gap-10 items-center justify-end flex-1">
            <a href="journal.php" class="hover:text-blue-400 transition-colors opacity-80">Journal</a>
        </div>
    </nav>

    <header class="explore-hero flex flex-col justify-center items-center text-center px-6">
        <span class="text-[10px] tracking-[0.6em] uppercase text-blue-500 mb-4 font-bold">Discovery</span>
        <h1 class="text-6xl md:text-7xl font-serif-premium mb-6 tracking-tight">Explore the Wild</h1>
        <p class="text-gray-400 tracking-[0.2em] uppercase text-[10px] opacity-70">Discover the most authentic mountain treks</p>
    </header>

    <main class="max-w-7xl mx-auto py-24 px-10 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
    <?php 
    $sql = "SELECT * FROM destinations ORDER BY id DESC"; // Mengambil data destinasi
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0):
        while($row = mysqli_fetch_assoc($result)): 
    ?>
        <a href="detail_explore.php?id=<?= $row['id'] ?>" class="group relative overflow-hidden rounded-sm aspect-[4/5] bg-zinc-900 shadow-2xl block transition-transform duration-500 hover:-translate-y-2">
            
            <img src="<?= $row['image_url'] ?>" alt="<?= $row['title'] ?>" class="object-cover w-full h-full opacity-60 group-hover:opacity-100 transition duration-1000 group-hover:scale-110">
            
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-90"></div>
            
            <div class="absolute inset-0 flex flex-col justify-end p-10 text-center">
                <h3 class="text-2xl font-serif-premium mb-2 italic translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <?= $row['title'] ?> </h3>
                <p class="text-[9px] tracking-[0.4em] uppercase text-blue-500 font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    <?= $row['location'] ?> </p>
            </div>
        </a>
    <?php 
        endwhile; 
    endif; 
    ?>
</div>
    </main>

    <footer class="py-16 border-t border-white/5 text-center text-[9px] tracking-[0.3em] uppercase text-gray-700">
        &copy; 2026 West Mountains Explore
    </footer>

    <script>
        const nav = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) nav.classList.add('nav-scrolled');
            else nav.classList.remove('nav-scrolled');
        });
    </script>
</body>
</html>