<?php 
include 'config/db.php'; 

// Mengambil ID dari URL (misal: detail_explore.php?id=1)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Mencari data spesifik gunung tersebut di database
$query = "SELECT * FROM destinations WHERE id = $id";
$result = mysqli_query($conn, $query);
$dest = mysqli_fetch_assoc($result);

// Jika ID tidak ada di database, lempar balik ke explore.php
if (!$dest) {
    header("Location: explore.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $dest['title'] ?> | West Mountains</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>

    <nav class="fixed w-full z-50 flex justify-between items-center px-12 py-8">
        <a href="explore.php" class="text-[9px] tracking-[0.4em] uppercase opacity-60 hover:opacity-100 flex items-center gap-2 transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to Explore
        </a>
        <a href="index.php" class="text-3xl font-serif-premium">W</a>
        <div class="w-24"></div>
    </nav>

    <header class="relative w-full h-[80vh] flex items-center justify-center overflow-hidden">
        <img src="<?= $dest['image_url'] ?>" class="absolute w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-[#050505] to-transparent"></div>
        
        <div class="relative text-center px-6">
            <h1 class="text-6xl md:text-8xl font-serif-premium italic tracking-tighter"><?= $dest['title'] ?></h1>
            <p class="mt-4 text-blue-500 tracking-[0.6em] uppercase text-xs font-bold"><?= $dest['location'] ?></p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-20 px-8">
        <div class="prose prose-invert lg:prose-xl">
            <h2 class="text-3xl font-serif-premium mb-8 italic">The Expedition Overview</h2>
            <p class="text-gray-400 leading-relaxed mb-6">
                This destination offers some of the most spectacular views in the <?= $dest['location'] ?> region. 
                As part of the West Mountains trek series, this peak represents the pinnacle of adventure and natural beauty.
            </p>
            <p class="text-gray-400 leading-relaxed">
                Whether you're looking for a challenging climb or a peaceful escape into the wilderness, 
                <strong><?= $dest['title'] ?></strong> provides an unforgettable experience for every explorer.
            </p>
        </div>
    </main>

    <footer class="py-20 text-center opacity-20 text-[9px] tracking-[0.3em] uppercase">
        &copy; 2026 West Mountains Guide
    </footer>

</body>
</html>