<?php 
include 'config/db.php'; 

// 1. Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Ambil data untuk halaman saat ini
$query = "SELECT * FROM journal WHERE id = $id";
$result = mysqli_query($conn, $query); 
$post = mysqli_fetch_assoc($result);

if (!$post) {
    header("Location: journal.php");
    exit;
}

// 3. Cari ID selanjutnya (Hanya 1 ID setelah ID saat ini)
$next_query = "SELECT id, title FROM journal WHERE id > $id ORDER BY id ASC LIMIT 1";
$next_result = mysqli_query($conn, $next_query);
$next_data = mysqli_fetch_assoc($next_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $post['title'] ?> | West Mountains</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Inter:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
        .post-content p:first-of-type::first-letter {
            float: left; font-size: 5rem; line-height: 1; padding-right: 15px; font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body>
    <header class="w-full h-[70vh] relative">
        <img src="<?= $post['image_url'] ?>" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 flex flex-col justify-center items-center text-center">
            <h1 class="text-6xl font-serif-premium italic"><?= $post['title'] ?></h1>
        </div>
    </header>

    <main class="max-w-3xl mx-auto py-20 px-6">
        <div class="post-content text-lg text-gray-400 leading-relaxed">
            <p><?= nl2br($post['content']) ?></p>
        </div>

        <div class="mt-20 pt-10 border-t border-white/5 text-center">
            <?php if ($next_data): ?>
                <p class="italic text-gray-600 mb-8 text-lg">"Ready for the next adventure?"</p>
                <a href="post.php?id=<?= $next_data['id'] ?>" 
                   class="inline-block text-[10px] tracking-[0.4em] uppercase border border-white/10 px-12 py-5 hover:bg-white hover:text-black transition-all duration-500 font-bold">
                   Next Story: <?= $next_data['title'] ?>
                </a>
            <?php else: ?>
                <p class="italic text-gray-600 mb-8 text-lg">"You've reached the end of our current tales."</p>
                <a href="journal.php" 
                   class="inline-block text-[10px] tracking-[0.4em] uppercase border border-white/10 px-12 py-5 hover:bg-blue-500 hover:border-blue-500 transition-all duration-500 font-bold">
                   Back to Journal
                </a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>